<?php

namespace App\Http\Requests;

class CompanyLogoUploadRequest extends SecureImageUploadRequest
{
    /**
     * Get the image field name
     *
     * @return string
     */
    protected function getImageFieldName(): string
    {
        return 'logo';
    }

    /**
     * Get custom validation rules for company logos
     *
     * @return array
     */
    protected function getCustomRules(): array
    {
        return [
            'logo' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp,svg', // SVG allowed for logos
                'max:1024', // 1MB max for logos
                'dimensions:min_width=50,min_height=50,max_width=1000,max_height=1000'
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
            'logo.required' => 'Please select a company logo.',
            'logo.file' => 'The uploaded file is not valid.',
            'logo.image' => 'The logo must be an image file.',
            'logo.mimes' => 'The logo must be a JPG, JPEG, PNG, WebP, or SVG file.',
            'logo.max' => 'The logo size cannot exceed 1MB.',
            'logo.dimensions' => 'The logo must be between 50x50 and 1000x1000 pixels.',
        ];
    }
}
