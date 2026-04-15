<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Google\Cloud\Vision\V1\ImageAnnotatorClient;
use Google\Cloud\Vision\V1\Feature\Type;
use Google\Cloud\Vision\V1\Image;
use Illuminate\Support\Facades\Storage;

class TestVisionCommand extends Command
{
    protected $signature = 'test:vision';
    protected $description = 'Test Google Cloud Vision API integration';

    public function handle()
    {
        try {
            $keyFile = config('google-cloud.key_file');
            $this->info("Using key file: " . $keyFile);

            if (!file_exists($keyFile)) {
                $this->error("Google Cloud key file not found at: " . $keyFile);
                return 1;
            }

            $imageAnnotator = new ImageAnnotatorClient([
                'credentials' => $keyFile
            ]);

            // Test with KTP image from temp folder
            $testImagePath = storage_path('app/temp/ktp.jpeg');
            
            if (!file_exists($testImagePath)) {
                $this->error("KTP image not found at: " . $testImagePath);
                $this->info("Please make sure ktp.jpeg exists in storage/app/temp/");
                return 1;
            }

            $this->info("Testing with KTP image: " . $testImagePath);

            $image = file_get_contents($testImagePath);
            $response = $imageAnnotator->textDetection($image);
            $texts = $response->getTextAnnotations();

            if (count($texts) == 0) {
                $this->warn('No text found in the KTP image.');
                $this->info('This might be due to image quality or format issues.');
                $imageAnnotator->close();
                return 0;
            }

            $this->info('✅ Google Cloud Vision API is working!');
            $this->info('📄 Text detected from KTP:');
            $this->line('---');
            $firstText = $texts->offsetGet(0);
            if ($firstText) {
                $fullText = $firstText->getDescription();
                $this->info($fullText);
                $this->line('---');
                
                // Try to parse KTP data
                $this->info('🔍 Attempting to parse KTP data...');
                $ktpData = $this->parseKtpData($fullText);
                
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
            }

            $imageAnnotator->close();
            return 0;

        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            return 1;
        }
    }

    protected function parseKtpData($text)
    {
        $data = [];
        $lines = explode("\n", $text);

        foreach ($lines as $line) {
            $line = trim($line);
            
            // Parse NIK (more flexible pattern)
            if (preg_match('/:\s*(\d{16})/', $line, $matches) && !isset($data['NIK'])) {
                $data['NIK'] = $matches[1];
            }
            
            // Parse Name (look for line after "Nama")
            if (preg_match('/Nama.*?:\s*(.+)/', $line, $matches)) {
                $data['Name'] = trim($matches[1]);
            }
            
            // Parse Place and Date of Birth
            if (preg_match('/Tempat\/Tgl Lahir\s*:\s*(.+),\s*(\d{2}-\d{2}-\d{4})/', $line, $matches)) {
                $data['Place of Birth'] = trim($matches[1]);
                $data['Date of Birth'] = $matches[2];
            }
            
            // Parse Gender
            if (preg_match('/Jenis Kelamin\s*:\s*(LAKI-LAKI|PEREMPUAN)/', $line, $matches)) {
                $data['Gender'] = $matches[1];
            }
            
            // Parse Address
            if (preg_match('/Alamat\s*:\s*(.+)/', $line, $matches)) {
                $data['Address'] = trim($matches[1]);
            }
            
            // Parse RT/RW
            if (preg_match('/RT\/RW\s*:\s*(\d+)\s*\/\s*(\d+)/', $line, $matches)) {
                $data['RT/RW'] = $matches[1] . '/' . $matches[2];
            }
            
            // Parse Religion
            if (preg_match('/Agama\s*:\s*(.+)/', $line, $matches)) {
                $data['Religion'] = trim($matches[1]);
            }
            
            // Parse Marital Status
            if (preg_match('/Status Perkawinan\s*:\s*(.+)/', $line, $matches)) {
                $data['Marital Status'] = trim($matches[1]);
            }
            
            // Parse Nationality
            if (preg_match('/Kewarganegaraan\s*:\s*(.+)/', $line, $matches)) {
                $data['Nationality'] = trim($matches[1]);
            }
        }

        return $data;
    }
}