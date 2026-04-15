<?php

namespace App\Http\Requests;

class ProfileImageUploadRequest extends SecureImageUploadRequest
{
    /**
     * Get the image field name
     *
     * @return string
     */
    protected function getImageFieldName(): string
    {
        return 'profile_image';
    }

    /**
     * Get custom validation rules for profile images
     *
     * @return array
     */
    protected function getCustomRules(): array
    {
        return [
            'profile_image' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp', // No SVG for profile images
                'max:2048', // 2MB max for profile images
                'dimensions:min_width=100,min_height=100,max_width=2000,max_height=2000'
            ]
        ];
    }

    /**
     * Get custom error messages
     *
     * @return array
     */
    public function messages()
    {
        return [
            'profile_image.required' => 'Please select a profile image.',
            'profile_image.file' => 'The uploaded file is not valid.',
            'profile_image.image' => 'The profile image must be an image file.',
            'profile_image.mimes' => 'The profile image must be a JPG, JPEG, PNG, or WebP file.',
            'profile_image.max' => 'The profile image size cannot exceed 2MB.',
            'profile_image.dimensions' => 'The profile image must be between 100x100 and 2000x2000 pixels.',
        ];
    }
}
