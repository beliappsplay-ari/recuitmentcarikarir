<?php

namespace App\Services;

use Google\Cloud\Vision\V1\ImageAnnotatorClient;
use Google\Cloud\Vision\V1\Feature\Type;
use Google\Cloud\Vision\V1\Likelihood;
use Google\Cloud\Vision\V1\Image;
use Google\Cloud\Vision\V1\TextAnnotation;
use Illuminate\Support\Facades\Storage;

class OcrService
{
    protected $imageAnnotator;

    public function __construct()
    {
        // Don't initialize client in constructor
        // Will be initialized when needed
    }

    /**
     * Get or create ImageAnnotator client
     */
    private function getImageAnnotator()
    {
        if (!$this->imageAnnotator) {
            $keyFile = storage_path('app/google-cloud-key.json');
            
            if (file_exists($keyFile)) {
                putenv('GOOGLE_APPLICATION_CREDENTIALS=' . $keyFile);
                try {
                    $this->imageAnnotator = new ImageAnnotatorClient();
                } catch (\Exception $e) {
                    \Log::error('Failed to create ImageAnnotatorClient: ' . $e->getMessage());
                    throw $e;
                }
            } else {
                \Log::error('Google Cloud credentials file not found');
            }
        }
        return $this->imageAnnotator;
    }

    /**
     * Extract text from an image using OCR
     *
     * @param string $imagePath
     * @return array
     */
    public function extractTextFromImage($imagePath)
    {
        try {
            // Preprocess image
            $image = $this->preprocessImage($imagePath);
            
            // Read image content
            $imageContent = file_get_contents($image);
            
            // Create Image object
            $visionImage = new Image();
            $visionImage->setContent($imageContent);
            
            // Perform text detection
            $imageAnnotator = $this->getImageAnnotator();
            if (!$imageAnnotator) {
                throw new \Exception('Google Cloud Vision client not available');
            }

            $response = $imageAnnotator->textDetection($visionImage);
            $texts = $response->getTextAnnotations();
            
            if (count($texts) === 0) {
                throw new \Exception('No text detected in the image');
            }

            // Get full text safely
            $firstText = $texts->offsetGet(0);
            if (!$firstText) {
                throw new \Exception('Could not get text from OCR response');
            }

            $fullText = $firstText->getDescription();
            if (empty($fullText)) {
                throw new \Exception('Extracted text is empty');
            }
            
            // Log the extracted text for debugging
            \Log::info('OCR Extracted Text:', ['text' => $fullText]);
            
            // Parse the text
            $result = $this->parseKtpData($fullText);
            
            // Clean up temporary files
            if ($image !== $imagePath) {
                unlink($image);
            }
            
            return $result;
        } catch (\Exception $e) {
            \Log::error('OCR Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to process image',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Mock OCR process for testing/development
     * In production, replace this with actual OCR service
     */
    private function mockOcrProcess($imagePath)
    {
        // This is just a mock function
        // In production, implement actual OCR here
        return "PROVINSI JAWA BARAT\nKOTA BANDUNG\nNIK: 3273081234567890\nNama: JOHN DOE\nTempat/Tgl Lahir: BANDUNG, 01-01-1990\nJenis Kelamin: LAKI-LAKI\nGol. Darah: O\nAlamat: JL. CONTOH NO. 123\nRT/RW: 001/002\nKel/Desa: CONTOH\nKecamatan: CONTOH\nAgama: ISLAM\nStatus Perkawinan: BELUM KAWIN\nPekerjaan: KARYAWAN SWASTA\nKewarganegaraan: WNI\nBerlaku Hingga: SEUMUR HIDUP";
    }

    /**
     * Preprocess image for better OCR results
     * 
     * @param string $imagePath
     * @return string Path to processed image
     */
    private function preprocessImage($imagePath)
    {
        try {
            // Create Intervention Image instance
            $image = \Image::make($imagePath);
            
            // Convert to grayscale
            $image->greyscale();
            
            // Increase contrast
            $image->contrast(10);
            
            // Adjust brightness if needed
            $image->brightness(10);
            
            // Resize if too large (max 2048px width/height while maintaining aspect ratio)
            $maxDimension = 2048;
            if ($image->width() > $maxDimension || $image->height() > $maxDimension) {
                $image->resize($maxDimension, $maxDimension, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            }
            
            // Save processed image
            $processedPath = storage_path('app/temp/' . uniqid('ocr_') . '.jpg');
            $image->save($processedPath, 100);
            
            return $processedPath;
        } catch (\Exception $e) {
            \Log::warning('Image preprocessing failed: ' . $e->getMessage());
            return $imagePath; // Return original if preprocessing fails
        }
    }

    /**
     * Parse KTP text data into structured format
     */
    private function parseKtpData($text)
    {
        $data = [
            'success' => true,
            'data' => [
                'nik' => '',
                'name' => '',
                'place_of_birth' => '',
                'date_of_birth' => '',
                'gender' => '',
                'address' => '',
                'rt_rw' => '',
                'village' => '',
                'district' => '',
                'religion' => '',
                'marital_status' => '',
                'nationality' => ''
            ]
        ];

        $lines = explode("\n", $text);
        $fullAddress = [];
        $foundNik = false;
        $foundGolDarah = false;

        for ($i = 0; $i < count($lines); $i++) {
            $line = trim($lines[$i]);
            
            // Parse NIK - 16 digit number
            if (preg_match('/(\d{16})/', $line, $matches)) {
                if (isset($matches[1]) && empty($data['data']['nik'])) {
                    $data['data']['nik'] = $matches[1];
                    $foundNik = true;
                    
                    // Name should be the next line after NIK
                    if (isset($lines[$i + 1])) {
                        $nextLine = trim($lines[$i + 1]);
                        // Skip if it's a label line
                        if (!preg_match('/^(Nama|Tempat|Jenis|Alamat|RT|Kel|Kecamatan|Agama|Status|Pekerjaan|Kewarganegaraan|Berlaku)/i', $nextLine)) {
                            // Clean up name - remove colon prefix if exists
                            $cleanName = preg_replace('/^:\s*/', '', $nextLine);
                            $data['data']['name'] = $cleanName;
                        }
                    }
                }
            }
            
            // Parse Place and Date of Birth
            if (preg_match('/Tempat\/Tgl Lahir\s*:\s*(.+),\s*(\d{2}-\d{2}-\d{4})/', $line, $matches)) {
                if (isset($matches[1]) && isset($matches[2])) {
                    $data['data']['place_of_birth'] = trim($matches[1]);
                    $data['data']['date_of_birth'] = date('Y-m-d', strtotime($matches[2]));
                }
            }
            
            // Parse Gender
            if (preg_match('/Jenis [Kk]elamin\s*:\s*(LAKI-LAKI|PEREMPUAN)/', $line, $matches)) {
                if (isset($matches[1])) {
                    $data['data']['gender'] = $matches[1] === 'LAKI-LAKI' ? 'Male' : 'Female';
                }
            }
            
            // Alternative gender parsing
            if (empty($data['data']['gender']) && preg_match('/(LAKI-LAKI|PEREMPUAN)/', $line, $matches)) {
                if (isset($matches[1])) {
                    $data['data']['gender'] = $matches[1] === 'LAKI-LAKI' ? 'Male' : 'Female';
                }
            }
            
            // Parse Address - multiple strategies
            
            // Strategy 1: Look for address after "Gol. Darah" line (common pattern)
            if (preg_match('/Gol\.\s*Darah/', $line)) {
                if (isset($lines[$i + 1])) {
                    $nextLine = trim($lines[$i + 1]);
                    // Address typically starts with colon after Gol. Darah
                    if (preg_match('/^:\s*(.+)/', $nextLine, $matches)) {
                        if (isset($matches[1]) && !preg_match('/^(RT|Kel|Kecamatan|Agama|Status)/i', $matches[1])) {
                            $fullAddress[] = trim($matches[1]);
                        }
                    }
                }
            }
            
            // Strategy 2: Look for "Alamat" label specifically
            if (preg_match('/Alamat\s*:\s*(.+)/', $line, $matches)) {
                if (isset($matches[1])) {
                    $fullAddress[] = trim($matches[1]);
                }
            }
            
            // Strategy 3: Handle case where "Alamat" is on separate line from its value
            if (trim($line) === 'Alamat' && isset($lines[$i + 1])) {
                $nextLine = trim($lines[$i + 1]);
                if (preg_match('/^:\s*(.+)/', $nextLine, $matches)) {
                    if (isset($matches[1])) {
                        $fullAddress[] = trim($matches[1]);
                    }
                } elseif (!preg_match('/^(RT|Kel|Kecamatan|Agama|Status|Pekerjaan|Jenis)/i', $nextLine) && !empty($nextLine)) {
                    // If next line doesn't start with other labels and is not empty, it's likely the address
                    $fullAddress[] = $nextLine;
                }
            }
            
            // Strategy 4: Look for street patterns that typically appear in addresses
            if (empty($fullAddress) && preg_match('/^(JL\.|JALAN|JL\s|DUSUN|KAMPUNG|KP\.|PERUMAHAN)(.+)/', $line, $matches)) {
                if (isset($matches[0])) {
                    $fullAddress[] = trim($matches[0]);
                }
            }
            
            // Parse RT/RW
            if (preg_match('/RT\/RW\s*:\s*(\d+)\s*\/\s*(\d+)/', $line, $matches)) {
                if (isset($matches[1]) && isset($matches[2])) {
                    $data['data']['rt_rw'] = $matches[1] . '/' . $matches[2];
                    $fullAddress[] = 'RT/RW ' . $matches[1] . '/' . $matches[2];
                }
            }
            
            // Handle case where "RT/RW" is on separate line from its value
            if (empty($data['data']['rt_rw']) && trim($line) === 'RT/RW' && isset($lines[$i + 1])) {
                $nextLine = trim($lines[$i + 1]);
                if (preg_match('/^:\s*(\d+)\s*\/\s*(\d+)/', $nextLine, $matches)) {
                    if (isset($matches[1]) && isset($matches[2])) {
                        $data['data']['rt_rw'] = $matches[1] . '/' . $matches[2];
                        $fullAddress[] = 'RT/RW ' . $matches[1] . '/' . $matches[2];
                    }
                }
            }
            
            // Parse Kel/Desa
            if (preg_match('/Kel\/Desa\s*:\s*(.+)/', $line, $matches)) {
                if (isset($matches[1])) {
                    $data['data']['village'] = trim($matches[1]);
                    $fullAddress[] = trim($matches[1]);  // Add village to address
                }
            }
            
            // Alternative Kel/Desa parsing without space before colon
            if (empty($data['data']['village']) && preg_match('/Kel\/Desa\s*:(.+)/', $line, $matches)) {
                if (isset($matches[1])) {
                    $data['data']['village'] = trim($matches[1]);
                    $fullAddress[] = trim($matches[1]);  // Add village to address
                }
            }
            
            // Handle case where "Kel/Desa" is on separate line from its value
            if (empty($data['data']['village']) && trim($line) === 'Kel/Desa' && isset($lines[$i + 1])) {
                $nextLine = trim($lines[$i + 1]);
                if (preg_match('/^:(.+)/', $nextLine, $matches)) {
                    if (isset($matches[1])) {
                        $data['data']['village'] = trim($matches[1]);
                        $fullAddress[] = trim($matches[1]);
                    }
                }
            }
            
            // Parse Kecamatan
            if (preg_match('/Kecamatan\s*:\s*(.+)/', $line, $matches)) {
                if (isset($matches[1])) {
                    $data['data']['district'] = trim($matches[1]);
                    $fullAddress[] = trim($matches[1]);  // Add district to address
                }
            }
            
            // Handle case where "Kecamatan" is on separate line from its value
            if (empty($data['data']['district']) && trim($line) === 'Kecamatan' && isset($lines[$i + 1])) {
                $nextLine = trim($lines[$i + 1]);
                if (preg_match('/^:\s*(.+)/', $nextLine, $matches)) {
                    if (isset($matches[1])) {
                        $data['data']['district'] = trim($matches[1]);
                        $fullAddress[] = trim($matches[1]);
                    }
                }
            }
            
            // Parse Religion
            if (preg_match('/Agama\s*:\s*(.+)/', $line, $matches)) {
                if (isset($matches[1])) {
                    $data['data']['religion'] = trim($matches[1]);
                }
            }
            
            // Alternative religion parsing - look for standalone religion
            if (empty($data['data']['religion'])) {
                if (preg_match('/^:\s*(ISLAM|KRISTEN|KATOLIK|HINDU|BUDDHA|KONGHUCU)/', $line, $matches)) {
                    if (isset($matches[1])) {
                        $data['data']['religion'] = trim($matches[1]);
                    }
                } elseif (preg_match('/^(ISLAM|KRISTEN|KATOLIK|HINDU|BUDDHA|KONGHUCU)$/', $line, $matches)) {
                    if (isset($matches[1])) {
                        $data['data']['religion'] = trim($matches[1]);
                    }
                }
            }
            
            // Parse Marital Status
            if (preg_match('/Status Perkawinan\s*:\s*(.+)/', $line, $matches)) {
                if (isset($matches[1])) {
                    $status = trim($matches[1]);
                    // Map to database enum values: ['Single', 'Married', 'Divorced']
                    if (stripos($status, 'BELUM KAWIN') !== false) {
                        $data['data']['marital_status'] = 'Single';
                    } elseif (stripos($status, 'KAWIN') !== false && stripos($status, 'BELUM') === false) {
                        $data['data']['marital_status'] = 'Married';
                    } elseif (stripos($status, 'CERAI HIDUP') !== false || stripos($status, 'CERAI MATI') !== false) {
                        $data['data']['marital_status'] = 'Divorced';
                    }
                }
            }
            
            // Parse Nationality
            if (preg_match('/Kewarganegaraan\s*:\s*(.+)/', $line, $matches)) {
                if (isset($matches[1])) {
                    $nationality = trim($matches[1]);
                    $data['data']['nationality'] = $nationality === 'WNI' ? 'Indonesia' : $nationality;
                }
            }
        }

        // Combine full address
        if (!empty($fullAddress)) {
            $data['data']['address'] = implode(', ', $fullAddress);
        }

        return $data;
    }

    /**
     * Process KTP file upload for OCR
     * 
     * @param \Illuminate\Http\UploadedFile $file
     * @return array
     */
    public function processKtp(\Illuminate\Http\UploadedFile $file)
    {
        try {
            // Check if Google Cloud Vision is available
            if ($this->isGoogleCloudAvailable()) {
                // Store file temporarily
                $tempPath = $file->store('temp', 'local');
                $fullPath = storage_path('app/' . $tempPath);
                
                // Process with OCR
                $result = $this->extractTextFromImage($fullPath);
                
                // Clean up
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
                
                return $result;
            } else {
                // Fallback to mock data for development
                return $this->getMockKtpData();
            }
        } catch (\Exception $e) {
            \Log::error('OCR Processing failed: ' . $e->getMessage());
            
            // Return error instead of mock data
            return [
                'success' => false,
                'message' => 'Failed to process KTP image',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Check if Google Cloud Vision is available and properly configured
     * 
     * @return bool
     */
    private function isGoogleCloudAvailable()
    {
        try {
            $imageAnnotator = $this->getImageAnnotator();
            if (!$imageAnnotator) {
                return false;
            }

            // Try a simple test request
            $testImage = base64_decode('/9j/4AAQSkZJRgABAQEAAAAAAAD/2wBDAAEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/2wBDAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAv/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIRAxEAPwA/AB8=');
            
            $visionImage = new \Google\Cloud\Vision\V1\Image();
            $visionImage->setContent($testImage);
            
            $response = $imageAnnotator->textDetection($visionImage);
            
            return true;
        } catch (\Exception $e) {
            \Log::warning('Google Cloud Vision not available: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get mock KTP data for development/testing
     * 
     * @return array
     */
    private function getMockKtpData()
    {
        return [
            'success' => true,
            'data' => [
                'nik' => '3273232507920002',
                'name' => 'HERRY SABARUDIN',
                'place_of_birth' => 'BANDUNG',
                'date_of_birth' => '1992-07-25',
                'gender' => 'Male',
                'address' => 'JL. SALUYU INDAH IV NO.1, RT/RW 004/010, Kel/Desa DERWATE, Kecamatan RANCASARI',
                'rt_rw' => '004/010',
                'village' => 'DERWATE',
                'district' => 'RANCASARI',
                'religion' => 'ISLAM',
                'marital_status' => 'Single',
                'nationality' => 'Indonesia',
                'is_mock' => true // Flag to indicate this is mock data
            ]
        ];
    }
}