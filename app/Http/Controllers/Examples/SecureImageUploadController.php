<?php

namespace App\Http\Controllers\Examples;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileImageUploadRequest;
use App\Http\Requests\CompanyLogoUploadRequest;
use App\Http\Requests\DocumentImageUploadRequest;
use App\Services\SecureImageUploadService;
use Illuminate\Http\Request;

class SecureImageUploadController extends Controller
{
    protected $uploadService;

    public function __construct(SecureImageUploadService $uploadService)
    {
        $this->uploadService = $uploadService;
        
        // Apply secure upload middleware to all methods
        $this->middleware('secure_upload');
    }

    /**
     * Upload profile image
     */
    public function uploadProfileImage(ProfileImageUploadRequest $request)
    {
        try {
            $filePath = $this->uploadService->uploadImage(
                $request->file('profile_image'),
                'profiles',
                [
                    'resize' => [
                        'width' => 500,
                        'height' => 500
                    ]
                ]
            );

            // Save to user profile
            auth()->user()->update(['profile_image' => $filePath]);

            return response()->json([
                'success' => true,
                'message' => 'Profile image uploaded successfully',
                'file_path' => $filePath,
                'file_url' => asset($filePath)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Upload company logo
     */
    public function uploadCompanyLogo(CompanyLogoUploadRequest $request)
    {
        try {
            $filePath = $this->uploadService->uploadImage(
                $request->file('logo'),
                'companies/logos',
                [
                    'resize' => [
                        'width' => 300,
                        'height' => 300
                    ]
                ]
            );

            // Save to company profile
            auth()->user()->company->update(['logo' => $filePath]);

            return response()->json([
                'success' => true,
                'message' => 'Company logo uploaded successfully',
                'file_path' => $filePath,
                'file_url' => asset($filePath)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Upload document image
     */
    public function uploadDocumentImage(DocumentImageUploadRequest $request)
    {
        try {
            $filePath = $this->uploadService->uploadImage(
                $request->file('document'),
                'documents/verification'
            );

            return response()->json([
                'success' => true,
                'message' => 'Document uploaded successfully',
                'file_path' => $filePath,
                'file_url' => asset($filePath)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Upload multiple images (e.g., gallery)
     */
    public function uploadMultipleImages(Request $request)
    {
        $request->validate([
            'images' => 'required|array|max:10',
            'images.*' => 'required|file|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        try {
            $uploadedFiles = [];

            foreach ($request->file('images') as $index => $file) {
                $filePath = $this->uploadService->uploadImage(
                    $file,
                    'gallery',
                    [
                        'resize' => [
                            'width' => 1200 // Resize for web display
                        ]
                    ]
                );

                $uploadedFiles[] = [
                    'index' => $index,
                    'file_path' => $filePath,
                    'file_url' => asset($filePath),
                    'original_name' => $file->getClientOriginalName()
                ];
            }

            return response()->json([
                'success' => true,
                'message' => 'Images uploaded successfully',
                'files' => $uploadedFiles
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Delete uploaded image
     */
    public function deleteImage(Request $request)
    {
        $request->validate([
            'file_path' => 'required|string'
        ]);

        try {
            $deleted = $this->uploadService->deleteImage($request->file_path);

            if ($deleted) {
                return response()->json([
                    'success' => true,
                    'message' => 'Image deleted successfully'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete image'
                ], 422);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Get upload configuration for frontend
     */
    public function getUploadConfig()
    {
        return response()->json([
            'allowed_types' => SecureImageUploadService::getAllowedTypes(),
            'validation_rules' => [
                'profile_image' => SecureImageUploadService::getValidationRules('profile_image'),
                'logo' => SecureImageUploadService::getValidationRules('logo'),
                'document' => SecureImageUploadService::getValidationRules('document'),
            ]
        ]);
    }

    /**
     * Validate image before upload (AJAX)
     */
    public function validateImageAjax(Request $request)
    {
        try {
            $request->validate([
                'image' => 'required|file|image|mimes:jpg,jpeg,png,webp|max:5120'
            ]);

            $file = $request->file('image');
            
            // Perform security validation without uploading
            $imageInfo = getimagesize($file->getPathname());
            
            return response()->json([
                'valid' => true,
                'info' => [
                    'size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                    'dimensions' => [
                        'width' => $imageInfo[0],
                        'height' => $imageInfo[1]
                    ],
                    'original_name' => $file->getClientOriginalName()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'valid' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
}
