<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OcrService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class OcrController extends Controller
{
    protected $ocrService;

    public function __construct(OcrService $ocrService)
    {
        $this->ocrService = $ocrService;
    }

    /**
     * Process KTP image and extract data
     */
    public function processKtp(Request $request)
    {
        try {
            // Log the request for debugging
            Log::info('OCR Process KTP request received', [
                'has_file' => $request->hasFile('ktp_file'),
                'files' => $request->allFiles()
            ]);

            $validator = Validator::make($request->all(), [
                'ktp_file' => 'required|file|mimes:jpeg,png,jpg|max:2048'
            ]);

            if ($validator->fails()) {
                Log::warning('OCR validation failed', $validator->errors()->toArray());
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid file format or size',
                    'errors' => $validator->errors()
                ], 422);
            }

            if (!$request->hasFile('ktp_file')) {
                return response()->json([
                    'success' => false,
                    'message' => 'No file uploaded'
                ], 400);
            }

            $file = $request->file('ktp_file');
            
            // Log file info
            Log::info('Processing KTP file', [
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType()
            ]);
            
            // Process the KTP image using the OcrService
            $result = $this->ocrService->processKtp($file);
            
            Log::info('OCR processing completed', ['result' => $result]);
            
            return response()->json($result);

        } catch (\Exception $e) {
            Log::error('OCR Controller Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error processing KTP: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ], 500);
        }
    }
}