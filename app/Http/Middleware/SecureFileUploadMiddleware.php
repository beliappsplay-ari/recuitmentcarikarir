<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecureFileUploadMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if request contains file uploads
        if ($request->hasFile([])) {
            // Perform security checks on all uploaded files
            foreach ($request->allFiles() as $fileArray) {
                if (is_array($fileArray)) {
                    foreach ($fileArray as $file) {
                        $this->validateFileUpload($file);
                    }
                } else {
                    $this->validateFileUpload($fileArray);
                }
            }
        }

        return $next($request);
    }

    /**
     * Validate individual file upload for security
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @throws \Exception
     */
    private function validateFileUpload($file)
    {
        if (!$file || !$file->isValid()) {
            return;
        }

        // Check file size (max 10MB for any file)
        $maxSize = 10 * 1024 * 1024; // 10MB in bytes
        if ($file->getSize() > $maxSize) {
            abort(413, 'File size exceeds maximum allowed size.');
        }

        // Check for dangerous file extensions
        $dangerousExtensions = [
            'php', 'php3', 'php4', 'php5', 'phtml', 'phps',
            'exe', 'bat', 'cmd', 'com', 'scr', 'msi',
            'js', 'vbs', 'jar', 'app', 'deb', 'rpm',
            'sh', 'bash', 'csh', 'fish', 'ksh', 'zsh',
            'ps1', 'psm1', 'psd1', 'ps1xml', 'psc1', 'pssc'
        ];

        $extension = strtolower($file->getClientOriginalExtension());
        if (in_array($extension, $dangerousExtensions)) {
            abort(422, 'File type not allowed for security reasons.');
        }

        // Check MIME type for executables
        $dangerousMimeTypes = [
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
        ];

        $mimeType = $file->getMimeType();
        if (in_array($mimeType, $dangerousMimeTypes)) {
            abort(422, 'File type not allowed for security reasons.');
        }

        // Check for double extensions (e.g., file.jpg.php)
        $originalName = $file->getClientOriginalName();
        if (preg_match('/\.(php|exe|bat|cmd|sh|js|jar|app|deb|rpm)\./i', $originalName)) {
            abort(422, 'File name contains dangerous patterns.');
        }

        // Check file signature to prevent MIME type spoofing
        $this->validateFileSignature($file);

        // Check for null bytes in filename (directory traversal protection)
        if (strpos($originalName, "\0") !== false) {
            abort(422, 'Invalid filename detected.');
        }

        // Limit filename length
        if (strlen($originalName) > 255) {
            abort(422, 'Filename too long.');
        }
    }

    /**
     * Validate file signature matches claimed type
     *
     * @param \Illuminate\Http\UploadedFile $file
     */
    private function validateFileSignature($file)
    {
        $handle = fopen($file->getPathname(), 'rb');
        $signature = fread($handle, 8);
        fclose($handle);

        // Known executable signatures to block
        $executableSignatures = [
            "\x4D\x5A", // MZ (DOS/Windows executable)
            "\x7F\x45\x4C\x46", // ELF (Linux executable)
            "\xCA\xFE\xBA\xBE", // Mach-O (macOS executable)
            "\xFE\xED\xFA\xCE", // Mach-O reverse byte order
            "\xFE\xED\xFA\xCF", // Mach-O 64-bit reverse byte order
            "\xCF\xFA\xED\xFE", // Mach-O 64-bit
            "\x50\x4B\x03\x04", // ZIP (could contain executables)
        ];

        foreach ($executableSignatures as $execSig) {
            if (substr($signature, 0, strlen($execSig)) === $execSig) {
                // Additional check for ZIP files - only allow if it's clearly a document
                if ($execSig === "\x50\x4B\x03\x04") {
                    $extension = strtolower($file->getClientOriginalExtension());
                    $allowedZipExtensions = ['docx', 'xlsx', 'pptx', 'odt', 'ods', 'odp'];
                    if (!in_array($extension, $allowedZipExtensions)) {
                        abort(422, 'Archive files are not allowed.');
                    }
                } else {
                    abort(422, 'Executable files are not allowed.');
                }
            }
        }
    }
}
