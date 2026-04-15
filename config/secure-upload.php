<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Secure File Upload Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains configuration options for secure file uploads
    |
    */

    'images' => [
        /*
        |--------------------------------------------------------------------------
        | Allowed Image Types
        |--------------------------------------------------------------------------
        |
        | MIME types and extensions allowed for image uploads
        |
        */
        'allowed_mime_types' => [
            'image/jpeg',
            'image/jpg',
            'image/png',
            'image/gif',
            'image/webp',
            'image/svg+xml' // Use with caution - only for trusted content
        ],

        'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'],

        /*
        |--------------------------------------------------------------------------
        | File Size Limits (in bytes)
        |--------------------------------------------------------------------------
        */
        'max_file_size' => 5242880, // 5MB
        'profile_image_max_size' => 2097152, // 2MB
        'logo_max_size' => 1048576, // 1MB
        'document_max_size' => 3145728, // 3MB

        /*
        |--------------------------------------------------------------------------
        | Image Dimensions
        |--------------------------------------------------------------------------
        */
        'max_width' => 4000,
        'max_height' => 4000,
        'min_width' => 50,
        'min_height' => 50,

        /*
        |--------------------------------------------------------------------------
        | Upload Paths
        |--------------------------------------------------------------------------
        */
        'upload_path' => 'uploads',
        'profile_path' => 'uploads/profiles',
        'company_path' => 'uploads/companies',
        'document_path' => 'uploads/documents',
        'ckeditor_path' => 'uploads/ckeditor',
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Settings
    |--------------------------------------------------------------------------
    */
    'security' => [
        /*
        |--------------------------------------------------------------------------
        | Dangerous File Extensions
        |--------------------------------------------------------------------------
        |
        | File extensions that are never allowed
        |
        */
        'forbidden_extensions' => [
            'php', 'php3', 'php4', 'php5', 'phtml', 'phps',
            'exe', 'bat', 'cmd', 'com', 'scr', 'msi',
            'js', 'vbs', 'jar', 'app', 'deb', 'rpm',
            'sh', 'bash', 'csh', 'fish', 'ksh', 'zsh',
            'ps1', 'psm1', 'psd1', 'ps1xml', 'psc1', 'pssc'
        ],

        /*
        |--------------------------------------------------------------------------
        | Dangerous MIME Types
        |--------------------------------------------------------------------------
        */
        'forbidden_mime_types' => [
            'application/x-executable',
            'application/x-msdownload',
            'application/x-msdos-program',
            'application/x-winexe',
            'application/x-javascript',
            'text/javascript',
            'application/javascript',
            'application/x-php',
            'application/x-httpd-php',
            'text/x-php',
            'application/java-archive',
            'application/x-java-archive'
        ],

        /*
        |--------------------------------------------------------------------------
        | SVG Security
        |--------------------------------------------------------------------------
        |
        | Patterns to detect in SVG files that indicate malicious content
        |
        */
        'svg_dangerous_patterns' => [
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
        ],

        /*
        |--------------------------------------------------------------------------
        | Content Scanning
        |--------------------------------------------------------------------------
        |
        | Patterns to scan in file content for malicious code
        |
        */
        'malicious_patterns' => [
            '/<\?php/i',
            '/<script/i',
            '/eval\(/i',
            '/base64_decode/i',
            '/exec\(/i',
            '/system\(/i',
            '/shell_exec/i'
        ],

        /*
        |--------------------------------------------------------------------------
        | File Signature Validation
        |--------------------------------------------------------------------------
        |
        | Enable validation of file signatures against file extensions
        |
        */
        'validate_file_signature' => true,

        /*
        |--------------------------------------------------------------------------
        | Maximum Filename Length
        |--------------------------------------------------------------------------
        */
        'max_filename_length' => 255,
    ],

    /*
    |--------------------------------------------------------------------------
    | Processing Options
    |--------------------------------------------------------------------------
    */
    'processing' => [
        /*
        |--------------------------------------------------------------------------
        | Image Resizing
        |--------------------------------------------------------------------------
        |
        | Automatically resize large images to reduce file size and prevent
        | memory exhaustion attacks
        |
        */
        'auto_resize' => true,
        'max_resize_width' => 2000,
        'max_resize_height' => 2000,

        /*
        |--------------------------------------------------------------------------
        | Image Quality
        |--------------------------------------------------------------------------
        |
        | JPEG quality for resized images (1-100)
        |
        */
        'jpeg_quality' => 85,

        /*
        |--------------------------------------------------------------------------
        | Strip Metadata
        |--------------------------------------------------------------------------
        |
        | Remove EXIF and other metadata from images for privacy and security
        |
        */
        'strip_metadata' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging
    |--------------------------------------------------------------------------
    */
    'logging' => [
        'log_uploads' => true,
        'log_security_violations' => true,
        'log_channel' => 'daily',
    ],
];
