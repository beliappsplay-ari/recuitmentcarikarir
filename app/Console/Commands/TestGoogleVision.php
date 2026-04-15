<?php

namespace App\Console\Commands;

use Google\Cloud\Vision\V1\ImageAnnotatorClient;
use Illuminate\Console\Command;

class TestGoogleVision extends Command
{
    protected $signature = 'test:vision';
    protected $description = 'Test Google Cloud Vision API connection';

    public function handle()
    {
        $this->info('Testing Google Cloud Vision API with KTP image...');

        try {
            // Initialize the client
            $imageAnnotator = new ImageAnnotatorClient();

            // Use existing KTP image
            $testImagePath = storage_path('app/temp/ktp.jpeg');
            
            if (!file_exists($testImagePath)) {
                $this->error('KTP image not found at: ' . $testImagePath);
                $this->info('Please make sure ktp.jpeg exists in storage/app/temp/');
                return 1;
            }

            $this->info('Using KTP image: ' . $testImagePath);

            // Attempt to perform text detection
            $image = file_get_contents($testImagePath);
            $response = $imageAnnotator->textDetection($image);
            $texts = $response->getTextAnnotations();

            if (count($texts) > 0) {
                $this->info('✅ Successfully connected to Google Cloud Vision API!');
                $this->info('📄 Detected text from KTP:');
                $this->line('---');
                $this->info($texts[0]->getDescription());
                $this->line('---');
                
                // Try to parse KTP data
                $this->info('🔍 Attempting to parse KTP data...');
                $ktpData = $this->parseKtpData($texts[0]->getDescription());
                
                if (!empty($ktpData)) {
                    $this->info('✅ Successfully parsed KTP data:');
                    foreach ($ktpData as $key => $value) {
                        if (!empty($value)) {
                            $this->info("  {$key}: {$value}");
                        }
                    }
                } else {
                    $this->warn('⚠️  Could not parse structured data from KTP');
                }
            } else {
                $this->warn('Connected successfully but no text was detected in the KTP image.');
            }

            $imageAnnotator->close();

            return 0;
        } catch (\Exception $e) {
            $this->error('Error testing Google Cloud Vision API:');
            $this->error($e->getMessage());
            return 1;
        }
    }

    protected function parseKtpData($text)
    {
        $data = [];
        $lines = explode("\n", $text);

        foreach ($lines as $line) {
            $line = trim($line);
            
            // Parse NIK
            if (preg_match('/NIK\s*:?\s*(\d{16})/', $line, $matches)) {
                $data['NIK'] = $matches[1];
            }
            
            // Parse Name
            if (preg_match('/Nama\s*:?\s*(.+)/', $line, $matches)) {
                $data['Name'] = trim($matches[1]);
            }
            
            // Parse Place of Birth
            if (preg_match('/Tempat.*Lahir\s*:?\s*(.+)/', $line, $matches)) {
                $data['Place of Birth'] = trim($matches[1]);
            }
            
            // Parse Date of Birth
            if (preg_match('/(\d{2}[-\/]\d{2}[-\/]\d{4})/', $line, $matches)) {
                $data['Date of Birth'] = $matches[1];
            }
            
            // Parse Gender
            if (preg_match('/Jenis.*Kelamin\s*:?\s*(LAKI-LAKI|PEREMPUAN)/', $line, $matches)) {
                $data['Gender'] = $matches[1];
            }
            
            // Parse Address
            if (preg_match('/Alamat\s*:?\s*(.+)/', $line, $matches)) {
                $data['Address'] = trim($matches[1]);
            }
            
            // Parse Religion
            if (preg_match('/Agama\s*:?\s*(.+)/', $line, $matches)) {
                $data['Religion'] = trim($matches[1]);
            }
            
            // Parse Marital Status
            if (preg_match('/Status.*Perkawinan\s*:?\s*(.+)/', $line, $matches)) {
                $data['Marital Status'] = trim($matches[1]);
            }
        }

        return $data;
    }

    protected function createTestImage($path)
    {
        // Create a simple image with text using GD
        $image = imagecreatetruecolor(400, 100);
        $bg = imagecolorallocate($image, 255, 255, 255);
        $textColor = imagecolorallocate($image, 0, 0, 0);
        
        // Fill background
        imagefill($image, 0, 0, $bg);
        
        // Add text
        imagestring($image, 5, 150, 40, 'Test OCR Image', $textColor);
        
        // Save image
        imagepng($image, $path);
        imagedestroy($image);
    }
}