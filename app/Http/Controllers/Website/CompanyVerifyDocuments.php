<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Notifications\SendProfileVerificationDocumentSubmittedNotification;
use App\Services\SecureImageUploadService;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class CompanyVerifyDocuments extends Controller
{
    public function index()
    {
        try {
            $company = auth()->user()->company->load('media');
            
            // DISABLED: Plan verification check removed
            // if (! auth()->user()->company->userPlan->plan->profile_verify) {
            //     abort(403);
            // }

            return view('frontend.pages.company.verify-documents', [
                'company' => $company,
            ]);
        } catch (\Exception $e) {

            flashError('An error occurred: '.$e->getMessage());

            return back();
        }

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        try {
            // validation permission
            $company = auth()->user()->company->load('media');
            
            // Use secure image upload validation
            $request->validate([
                'document' => [
                    'required',
                    'file',
                    'image',
                    'mimes:jpg,jpeg,png,webp', // Only safe image formats
                    'max:3072', // 3MB max for documents
                    'dimensions:min_width=200,min_height=200,max_width=4000,max_height=4000'
                ]
            ], [
                'document.required' => 'Please select a document image.',
                'document.image' => 'The document must be an image file.',
                'document.mimes' => 'The document must be a JPG, JPEG, PNG, or WebP file.',
                'document.max' => 'The document size cannot exceed 3MB.',
                'document.dimensions' => 'The document image must be between 200x200 and 4000x4000 pixels.',
            ]);

            // Use secure image upload service
            $uploadService = new \App\Services\SecureImageUploadService();
            $filePath = $uploadService->uploadImage($request->file('document'), 'documents/verification');

            // Store using media library with secure path
            $company
                ->addMediaFromUrl(asset($filePath))
                ->toMediaCollection('document');

            // send notification to admins
            $adminRole = Role::query()->where('name', 'superadmin')->first();

            $adminRole->users->each(function ($admin) use ($company) {
                $admin->notify(new SendProfileVerificationDocumentSubmittedNotification($company));
            });

            flashSuccess(__('document_uploaded_success'));

            return redirect()->back();
        } catch (\Exception $e) {
            \Log::error('Document upload failed: ' . $e->getMessage());
            flashError('Document upload failed: ' . $e->getMessage());

            return back();
        }

        //        if ($request->hasFile('nid_front'))
        //        {
        //            $request->validate([
        //               'nid_front' => 'mimes:jpg,jpeg,png,pdf|max:2000'
        //            ]);
        //
        //            // if he already has an document then add new one
        //            // and mark as unverified
        //            if($company->hasMedia('nid_front'))
        //            {
        //                $company->nid_front_verified_at = null ;
        //            }
        //
        //            $company
        //                ->addMedia($request->file('nid_front'))
        //                ->toMediaCollection('nid_front');
        //        }
        //
        //        if ($request->hasFile('nid_back'))
        //        {
        //            $request->validate([
        //                'nid_back' => 'mimes:jpg,jpeg,png,pdf|max:2000'
        //            ]);
        //
        //            // if he already has an document then add new one
        //            // and mark as unverified
        //            if($company->hasMedia('nid_back'))
        //            {
        //                $company->nid_back_verified_at = null ;
        //            }
        //
        //            $company
        //                ->addMedia($request->file('nid_back'))
        //                ->toMediaCollection('nid_back');
        //        }
        //
        //        if ($request->hasFile('tin'))
        //        {
        //            $request->validate([
        //                'tin' => 'mimes:jpg,jpeg,png,pdf|max:2000'
        //            ]);
        //
        //            // if he already has an document then add new one
        //            // and mark as unverified
        //            if($company->hasMedia('tin'))
        //            {
        //                $company->tin_verified_at = null ;
        //            }
        //
        //            $company
        //                ->addMedia($request->file('tin'))
        //                ->toMediaCollection('tin');
        //        }
        //
        //        if ($company->tin_verified_at && $company->nid_front_verified_at && $company->nid_back_verified_at)
        //        {
        //            $company->is_profile_verified = true ;
        //        }else {
        //            $company->is_profile_verified = false ;
        //        }

        //        $company->save();
        //
        //
        //        return  redirect()->back();

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
