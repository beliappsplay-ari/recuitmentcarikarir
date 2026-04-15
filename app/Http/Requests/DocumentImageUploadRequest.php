<?php

namespace App\Http\Requests;

class DocumentImageUploadRequest extends SecureImageUploadRequest
{
    /**
     * Get the image field name
     *
     * @return string
     */
    protected function getImageFieldName(): string
    {
        return 'document';
    }

    /**
     * Get custom validation rules for document images
     *
     * @return array
     */
    protected function getCustomRules(): array
    {
        return [
            'document' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp', // No SVG for documents
                'max:3072', // 3MB max for documents
                'dimensions:min_width=200,min_height=200,max_width=4000,max_height=4000'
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
            'document.required' => 'Please select a document image.',
            'document.file' => 'The uploaded file is not valid.',
            'document.image' => 'The document must be an image file.',
            'document.mimes' => 'The document must be a JPG, JPEG, PNG, or WebP file.',
            'document.max' => 'The document size cannot exceed 3MB.',
            'document.dimensions' => 'The document image must be between 200x200 and 4000x4000 pixels.',
        ];
    }
}
