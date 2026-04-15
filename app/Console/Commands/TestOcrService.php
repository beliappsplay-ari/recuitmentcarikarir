<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\OcrService;
use Illuminate\Http\UploadedFile;

class TestOcrService extends Command
{
    protected $signature = 'test:ocr-service';
    protected $description = 'Test OCR Service directly';

    public function handle()
    {
        $this->info('Testing OCR Service...');

        try {
            $ocrService = app(OcrService::class);
            
            // Test with KTP image
            $ktpPath = storage_path('app/temp/ktp.jpeg');
            
            if (!file_exists($ktpPath)) {
                $this->error("KTP image not found at: $ktpPath");
                return 1;
            }

            // Create a fake UploadedFile for testing
            $file = new UploadedFile(
                $ktpPath, 
                'ktp.jpeg', 
                'image/jpeg', 
                null, 
                true // test mode
            );

            $this->info('Processing KTP with OCR Service...');
            $result = $ocrService->processKtp($file);

            $this->info('OCR Result:');
            $this->line(json_encode($result, JSON_PRETTY_PRINT));

            return 0;
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            $this->error('Trace: ' . $e->getTraceAsString());
            return 1;
        }
    }
}