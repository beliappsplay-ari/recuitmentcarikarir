<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class GlobalController extends Controller
{
    public function changeLanguage($lang)
    {
        try {
            session()->put('set_lang', $lang);
            app()->setLocale($lang);

            // menu list cache clear
            Cache::forget('menu_lists');

            return back();
        } catch (\Exception $e) {
            flashError('An error occurred: '.$e->getMessage());

            return back();
        }
    }

    public function fetchCurrentTranslatedText()
    {
        try {
            $json = base_path('resources/lang/'.app()->getLocale().'.json');

            if (file_exists($json)) {
                $json = json_decode(file_get_contents($json), true);
            } else {
                $json = [];
            }

            return $json;
        } catch (\Exception $e) {
            flashError('An error occurred: '.$e->getMessage());

            return back();
        }
    }

    public function checkUsername(Request $request, $name)
    {
        try {
            if (! auth('user')->check()) {
                abort(404);
            }

            if ($request->type == 'company_username') {
                $username_exists = User::where('username', $name)
                    ->where('id', '!=', auth()->id())
                    ->exists();

                return $username_exists ? 'true' : 'false';
            }

            abort(404);
        } catch (\Exception $e) {
            flashError('An error occurred: '.$e->getMessage());

            return back();
        }
    }

    /**
     * Ckeditor image upload - SECURE VERSION
     *
     * @return array
     */
    public function ckeditorImageUpload(Request $request)
    {
        try {
            // Validate using secure image upload
            $request->validate([
                'upload' => [
                    'required',
                    'file',
                    'image',
                    'mimes:jpg,jpeg,png,webp', // No SVG for CKEditor
                    'max:2048', // 2MB max
                    'dimensions:max_width=2000,max_height=2000'
                ]
            ]);

            if ($request->hasFile('upload')) {
                // Use secure image upload service
                $uploadService = new \App\Services\SecureImageUploadService();
                $filePath = $uploadService->uploadImage(
                    $request->file('upload'), 
                    'ckeditor',
                    ['resize' => ['width' => 1200]] // Resize large images
                );

                $url = asset($filePath);

                return response()->json([
                    'uploaded' => true,
                    'url' => $url,
                ]);
            }

            return response()->json([
                'uploaded' => false,
                'error' => ['message' => 'No file uploaded.']
            ]);

        } catch (\Exception $e) {
            \Log::error('CKEditor image upload failed: ' . $e->getMessage());

            return response()->json([
                'uploaded' => false,
                'error' => ['message' => $e->getMessage()]
            ]);
        }
    }

    public function migrateData()
    {
        try {
            \Artisan::call('migrate');

            session()->flash('success', 'Migrated Successfully');

            return redirect()->route('website.home');
        } catch (\Exception $e) {
            flashError('An error occurred: '.$e->getMessage());

            return back();
        }
    }

    public function optimizeClear()
    {
        try {
            \Artisan::call('optimize:clear');

            flashSuccess('Cache cleared successfully');

            return back();
        } catch (\Exception $e) {
            flashError('An error occurred: '.$e->getMessage());

            return back();
        }
    }
}
