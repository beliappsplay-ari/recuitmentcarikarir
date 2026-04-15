<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class SecureImageUploadService
{
    /**
     * Allowed image MIME types
     */
    private const ALLOWED_MIME_TYPES = [
        'image/jpeg',
        'image/jpg', 
        'image/png',
        'image/gif',
        'image/webp',
        'image/svg+xml'
    ];

    /**
     * Allowed file extensions
     */
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];

    /**
     * Maximum file size in bytes (5MB default)
     */
    private const MAX_FILE_SIZE = 5242880; // 5MB

    /**
     * Maximum image dimensions
     */
    private const MAX_WIDTH = 4000;
    private const MAX_HEIGHT = 4000;

    /**
     * Upload and validate image file securely
     *
     * @param UploadedFile $file
     * @param string $path
     * @param array $options
     * @return string|null
     * @throws \Exception
     */
    public function uploadImage(UploadedFile $file, string $path, array $options = []): ?string
    {
        // 1. Basic validation
        $this->validateImageFile($file);

        // 2. Security validation
        $this->performSecurityChecks($file);

        // 3. Generate secure filename
        $fileName = $this->generateSecureFileName($file);

        // 4. Process image if needed
        if (!empty($options['resize'])) {
            $file = $this->resizeImage($file, $options['resize']);
        }

        // 5. Upload to secure location
        $uploadPath = $this->uploadToSecureLocation($file, $path, $fileName);

        return $uploadPath;
    }

    /**
     * Validate image file
     *
     * @param UploadedFile $file
     * @throws \Exception
     */
    private function validateImageFile(UploadedFile $file): void
    {
        // Check if file was uploaded
        if (!$file->isValid()) {
            throw new \Exception('File upload failed.');
        }

        // Check file size
        if ($file->getSize() > self::MAX_FILE_SIZE) {
            throw new \Exception('File size exceeds maximum allowed size of 5MB.');
        }

        // Check MIME type
        $mimeType = $file->getMimeType();
        if (!in_array($mimeType, self::ALLOWED_MIME_TYPES)) {
            throw new \Exception('Invalid file type. Only images are allowed.');
        }

        // Check file extension
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, self::ALLOWED_EXTENSIONS)) {
            throw new \Exception('Invalid file extension. Only ' . implode(', ', self::ALLOWED_EXTENSIONS) . ' are allowed.');
        }

        // Check if it's actually an image using getimagesize
        $imageInfo = @getimagesize($file->getPathname());
        if ($imageInfo === false) {
            throw new \Exception('File is not a valid image.');
        }

        // Check image dimensions
        [$width, $height] = $imageInfo;
        if ($width > self::MAX_WIDTH || $height > self::MAX_HEIGHT) {
            throw new \Exception("Image dimensions exceed maximum allowed size of " . self::MAX_WIDTH . "x" . self::MAX_HEIGHT . " pixels.");
        }
    }

    /**
     * Perform additional security checks
     *
     * @param UploadedFile $file
     * @throws \Exception
     */
    private function performSecurityChecks(UploadedFile $file): void
    {
        // Check for embedded scripts in SVG files
        if ($file->getMimeType() === 'image/svg+xml') {
            $content = file_get_contents($file->getPathname());
            
            // Check for dangerous elements in SVG
            $dangerousPatterns = [
                '/<script/i',
                '/<object/i', 
                '/<embed/i',
                '/<iframe/i',
                '/javascript:/i',
                '/on\w+\s*=/i', // onclick, onload, etc.
                '/<use\s+href/i'
            ];

            foreach ($dangerousPatterns as $pattern) {
                if (preg_match($pattern, $content)) {
                    throw new \Exception('SVG file contains potentially dangerous content.');
                }
            }
        }

        // Check for executable code in image metadata
        $this->checkImageMetadata($file);

        // Verify file signature matches extension
        $this->verifyFileSignature($file);
    }

    /**
     * Check image metadata for embedded scripts
     *
     * @param UploadedFile $file
     */
    private function checkImageMetadata(UploadedFile $file): void
    {
        // Read file content to check for suspicious patterns
        $content = file_get_contents($file->getPathname());
        
        // Check for common script patterns in metadata
        $suspiciousPatterns = [
            '/<\?php/i',
            '/<script/i',
            '/eval\(/i',
            '/base64_decode/i',
            '/exec\(/i',
            '/system\(/i',
            '/shell_exec/i'
        ];

        foreach ($suspiciousPatterns as $pattern) {
            if (preg_match($pattern, $content)) {
                throw new \Exception('Image file contains suspicious content.');
            }
        }
    }

    /**
     * Verify file signature matches extension
     *
     * @param UploadedFile $file
     * @throws \Exception
     */
    private function verifyFileSignature(UploadedFile $file): void
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $handle = fopen($file->getPathname(), 'rb');
        $signature = fread($handle, 8);
        fclose($handle);

        $validSignatures = [
            'jpg' => ["\xFF\xD8\xFF"],
            'jpeg' => ["\xFF\xD8\xFF"],
            'png' => ["\x89\x50\x4E\x47\x0D\x0A\x1A\x0A"],
            'gif' => ["\x47\x49\x46\x38\x37\x61", "\x47\x49\x46\x38\x39\x61"],
            'webp' => ["\x52\x49\x46\x46"],
        ];

        if (isset($validSignatures[$extension])) {
            $isValid = false;
            foreach ($validSignatures[$extension] as $validSig) {
                if (substr($signature, 0, strlen($validSig)) === $validSig) {
                    $isValid = true;
                    break;
                }
            }

            if (!$isValid) {
                throw new \Exception('File signature does not match the file extension.');
            }
        }
    }

    /**
     * Generate secure filename
     *
     * @param UploadedFile $file
     * @return string
     */
    private function generateSecureFileName(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        
        // Generate unique filename using timestamp and random string
        $timestamp = time();
        $randomString = Str::random(16);
        
        return "{$timestamp}_{$randomString}.{$extension}";
    }

    /**
     * Resize image if needed
     *
     * @param UploadedFile $file
     * @param array $dimensions
     * @return UploadedFile
     */
    private function resizeImage(UploadedFile $file, array $dimensions): UploadedFile
    {
        $width = $dimensions['width'] ?? null;
        $height = $dimensions['height'] ?? null;

        if ($width || $height) {
            $image = Image::make($file->getPathname());
            
            if ($width && $height) {
                $image->resize($width, $height, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            } elseif ($width) {
                $image->widen($width, function ($constraint) {
                    $constraint->upsize();
                });
            } elseif ($height) {
                $image->heighten($height, function ($constraint) {
                    $constraint->upsize();
                });
            }

            $image->save($file->getPathname());
        }

        return $file;
    }

    /**
     * Upload file to secure location
     *
     * @param UploadedFile $file
     * @param string $path
     * @param string $fileName
     * @return string
     */
    private function uploadToSecureLocation(UploadedFile $file, string $path, string $fileName): string
    {
        // Ensure path doesn't contain dangerous characters
        $safePath = preg_replace('/[^a-zA-Z0-9_\-\/]/', '', $path);
        
        // Create full path
        $fullPath = 'uploads/' . trim($safePath, '/');
        
        // Move file to secure location
        $uploadedFile = $file->move(public_path($fullPath), $fileName);
        
        // Return relative path
        return $fullPath . '/' . $fileName;
    }

    /**
     * Validate request for image upload
     *
     * @param Request $request
     * @param string $fieldName
     * @param array $rules
     * @return array
     */
    public static function getValidationRules(string $fieldName = 'image', array $customRules = []): array
    {
        $defaultRules = [
            $fieldName => [
                'required',
                'file',
                'image',
                'mimes:' . implode(',', self::ALLOWED_EXTENSIONS),
                'max:' . (self::MAX_FILE_SIZE / 1024), // Convert to KB for Laravel validation
                'dimensions:max_width=' . self::MAX_WIDTH . ',max_height=' . self::MAX_HEIGHT
            ]
        ];

        return array_merge($defaultRules, $customRules);
    }

    /**
     * Get allowed file types for frontend validation
     *
     * @return array
     */
    public static function getAllowedTypes(): array
    {
        return [
            'mime_types' => self::ALLOWED_MIME_TYPES,
            'extensions' => self::ALLOWED_EXTENSIONS,
            'max_size' => self::MAX_FILE_SIZE,
            'max_dimensions' => [
                'width' => self::MAX_WIDTH,
                'height' => self::MAX_HEIGHT
            ]
        ];
    }

    /**
     * Delete uploaded image
     *
     * @param string $filePath
     * @return bool
     */
    public function deleteImage(string $filePath): bool
    {
        try {
            $fullPath = public_path($filePath);
            
            if (file_exists($fullPath)) {
                return unlink($fullPath);
            }
            
            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to delete image: ' . $e->getMessage());
            return false;
        }
    }
}
