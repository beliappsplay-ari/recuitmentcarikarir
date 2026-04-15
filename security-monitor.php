<?php
/**
 * Security Monitor Script for Upload Directories
 * Place this in your Laravel Commands or run as a scheduled task
 */

class SecurityMonitor
{
    private $uploadPaths = [
        'uploads/app',
        'uploads/file', 
        'uploads/images'
    ];
    
    private $dangerousExtensions = [
        'php', 'phtml', 'php3', 'php4', 'php5',
        'pl', 'py', 'jsp', 'asp', 'sh', 'cgi',
        'exe', 'bat', 'cmd', 'scr', 'com'
    ];
    
    public function scanForThreats()
    {
        $threats = [];
        $publicPath = public_path();
        
        foreach ($this->uploadPaths as $path) {
            $fullPath = $publicPath . '/' . $path;
            
            if (!is_dir($fullPath)) continue;
            
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($fullPath)
            );
            
            foreach ($iterator as $file) {
                if ($file->isFile()) {
                    $extension = strtolower($file->getExtension());
                    
                    if (in_array($extension, $this->dangerousExtensions)) {
                        $threats[] = [
                            'file' => $file->getPathname(),
                            'type' => 'dangerous_extension',
                            'extension' => $extension,
                            'size' => $file->getSize(),
                            'modified' => date('Y-m-d H:i:s', $file->getMTime())
                        ];
                    }
                    
                    // Check for suspicious content
                    if ($this->containsSuspiciousContent($file->getPathname())) {
                        $threats[] = [
                            'file' => $file->getPathname(),
                            'type' => 'suspicious_content',
                            'size' => $file->getSize(),
                            'modified' => date('Y-m-d H:i:s', $file->getMTime())
                        ];
                    }
                }
            }
        }
        
        return $threats;
    }
    
    private function containsSuspiciousContent($filePath)
    {
        $suspiciousPatterns = [
            'eval\(',
            'exec\(',
            'system\(',
            'shell_exec\(',
            'passthru\(',
            'file_get_contents\(',
            'base64_decode\(',
            'gzinflate\(',
            'str_rot13\(',
            '<?php',
            '<%'
        ];
        
        $content = file_get_contents($filePath, false, null, 0, 8192); // Read first 8KB
        
        foreach ($suspiciousPatterns as $pattern) {
            if (stripos($content, $pattern) !== false) {
                return true;
            }
        }
        
        return false;
    }
    
    public function quarantineFile($filePath)
    {
        $quarantinePath = storage_path('security/quarantine');
        
        if (!is_dir($quarantinePath)) {
            mkdir($quarantinePath, 0755, true);
        }
        
        $fileName = basename($filePath) . '.quarantine.' . time();
        $destinationPath = $quarantinePath . '/' . $fileName;
        
        if (move_uploaded_file($filePath, $destinationPath)) {
            \Log::warning('File quarantined', [
                'original_path' => $filePath,
                'quarantine_path' => $destinationPath
            ]);
            return true;
        }
        
        return false;
    }
}

// Usage example:
$monitor = new SecurityMonitor();
$threats = $monitor->scanForThreats();

if (!empty($threats)) {
    foreach ($threats as $threat) {
        echo "THREAT DETECTED: " . json_encode($threat) . "\n";
        
        // Optionally quarantine the file
        // $monitor->quarantineFile($threat['file']);
    }
} else {
    echo "No threats detected.\n";
}
