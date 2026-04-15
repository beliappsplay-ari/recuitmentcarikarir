<?php

namespace App\Http\Requests;

use App\Services\SecureImageUploadService;
use Illuminate\Foundation\Http\FormRequest;

class SecureImageUploadRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $fieldName = $this->getImageFieldName();
        
        return SecureImageUploadService::getValidationRules($fieldName, $this->getCustomRules());
    }

    /**
     * Get the image field name
     * Override this in child classes for different field names
     *
     * @return string
     */
    protected function getImageFieldName(): string
    {
        return 'image';
    }

    /**
     * Get custom validation rules
     * Override this in child classes for additional rules
     *
     * @return array
     */
    protected function getCustomRules(): array
    {
        return [];
    }

    /**
     * Get custom error messages
     *
     * @return array
     */
    public function messages()
    {
        $fieldName = $this->getImageFieldName();
        
        return [
            $fieldName . '.required' => 'Please select an image file.',
            $fieldName . '.file' => 'The uploaded file is not valid.',
            $fieldName . '.image' => 'The file must be an image.',
            $fieldName . '.mimes' => 'The image must be a file of type: jpg, jpeg, png, gif, webp, svg.',
            $fieldName . '.max' => 'The image size cannot exceed 5MB.',
            $fieldName . '.dimensions' => 'The image dimensions cannot exceed 4000x4000 pixels.',
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $this->performAdditionalValidation($validator);
        });
    }

    /**
     * Perform additional custom validation
     * Override this in child classes for specific validation
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    protected function performAdditionalValidation($validator)
    {
        $fieldName = $this->getImageFieldName();
        
        if ($this->hasFile($fieldName)) {
            $file = $this->file($fieldName);
            
            try {
                // Additional security checks
                $this->validateFileContent($file);
            } catch (\Exception $e) {
                $validator->errors()->add($fieldName, $e->getMessage());
            }
        }
    }

    /**
     * Validate file content for security
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @throws \Exception
     */
    private function validateFileContent($file)
    {
        // Check for suspicious file signatures
        $handle = fopen($file->getPathname(), 'rb');
        $header = fread($handle, 512);
        fclose($handle);

        // Check for executable signatures
        $executableSignatures = [
            "\x4D\x5A", // MZ (DOS/Windows executable)
            "\x7F\x45\x4C\x46", // ELF (Linux executable)
            "\xCA\xFE\xBA\xBE", // Mach-O (macOS executable)
            "\x50\x4B\x03\x04", // ZIP/JAR
        ];

        foreach ($executableSignatures as $signature) {
            if (strpos($header, $signature) === 0) {
                throw new \Exception('File appears to be an executable and is not allowed.');
            }
        }

        // Additional content validation for specific file types
        $mimeType = $file->getMimeType();
        
        if ($mimeType === 'image/svg+xml') {
            $this->validateSvgContent($file);
        }
    }

    /**
     * Validate SVG content for malicious code
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @throws \Exception
     */
    private function validateSvgContent($file)
    {
        $content = file_get_contents($file->getPathname());
        
        // List of dangerous SVG elements/attributes
        $dangerousPatterns = [
            '/<script[^>]*>/i',
            '/<object[^>]*>/i',
            '/<embed[^>]*>/i',
            '/<iframe[^>]*>/i',
            '/<link[^>]*>/i',
            '/<meta[^>]*>/i',
            '/javascript:/i',
            '/vbscript:/i',
            '/data:text\/html/i',
            '/on\w+\s*=/i', // onclick, onload, etc.
            '/<use[^>]*href\s*=\s*["\']?data:/i',
            '/xlink:href\s*=\s*["\']?data:/i',
        ];

        foreach ($dangerousPatterns as $pattern) {
            if (preg_match($pattern, $content)) {
                throw new \Exception('SVG file contains potentially malicious content.');
            }
        }
    }
}
