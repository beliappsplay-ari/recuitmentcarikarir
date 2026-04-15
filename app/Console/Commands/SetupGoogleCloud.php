<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SetupGoogleCloud extends Command
{
    protected $signature = 'setup:google-cloud';
    protected $description = 'Setup Google Cloud credentials and configuration';

    public function handle()
    {
        $this->info('Setting up Google Cloud configuration...');

        // Check if credentials file exists
        $credentialsPath = storage_path('app/google-cloud-key.json');
        if (!file_exists($credentialsPath)) {
            $this->error('Credentials file not found at: ' . $credentialsPath);
            $this->info('Please place your Google Cloud service account key at the above location.');
            return 1;
        }

        // Set environment variable
        $this->info('Setting GOOGLE_APPLICATION_CREDENTIALS environment variable...');
        $this->updateEnvironmentFile('GOOGLE_APPLICATION_CREDENTIALS', $credentialsPath);

        // Create temp directory if not exists
        $tempPath = storage_path('app/temp');
        if (!file_exists($tempPath)) {
            mkdir($tempPath, 0755, true);
            $this->info('Created temp directory at: ' . $tempPath);
        }

        $this->info('Google Cloud setup completed successfully!');
        return 0;
    }

    protected function updateEnvironmentFile($key, $value)
    {
        $path = base_path('.env');
        
        if (file_exists($path)) {
            $content = file_get_contents($path);
            
            // Check if key exists
            if (strpos($content, $key . '=') !== false) {
                // Replace existing value
                $content = preg_replace(
                    "/^{$key}=.*/m",
                    "{$key}=\"{$value}\"",
                    $content
                );
            } else {
                // Add new key-value pair
                $content .= "\n{$key}=\"{$value}\"";
            }
            
            file_put_contents($path, $content);
        }
    }
}