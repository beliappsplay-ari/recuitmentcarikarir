@extends('frontend.layouts.app')
@section('title')
    {{ __('settings') }}
@endsection
@section('main')
    <div class="dashboard-wrapper">
        <div class="container">
            <div class="row">
                <x-website.candidate.sidebar />
                <div class="col-lg-9">
                    <div class="dashboard-right">
                        <div class="dashboard-right-header rt-mb-32">
                            <div class="left-text m-0">
                                <h3 class="f-size-18 lh-1 m-0">Employee Details</h3>
                            </div>
                            <span class="sidebar-open-nav">
                                <i class="ph-list"></i>
                            </span>
                        </div>
                        <form action="{{ route('candidate.employeedetailscreate') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <!-- Display validation errors -->
                            @if ($errors->any())
                                <div class="alert alert-danger mb-4">
                                    <h6><i class="fas fa-exclamation-triangle me-2"></i>Please fix the following errors:</h6>
                                    <ul class="mb-0 mt-2">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            
                            <!-- Display success message -->
                            @if (session('success'))
                                <div class="alert alert-success mb-4">
                                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                                </div>
                            @endif
                        <div class="dashboard-account-setting-item">
                            <!-- Document Upload Section -->
                            <div class="dashboard-account-setting-item mt-4">
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <h4 class="f-size-16 mb-3">Upload Documents</h4>
                                        <p class="text-gray-500 mb-4">Please upload the required documents below. All documents must be in PDF format and less than 2MB in size.</p>
                                    </div>
                                    
                                    <!-- Show uploaded documents if any -->
                                    @if($documentsUploaded && !empty($uploadedDocuments))
                                    @endif
                                    
                                    <!-- KTP Upload -->
                                    <div class="col-lg-6 mb-4">
                                        <div class="upload-document-box border rounded p-3">
                                            <h5 class="mb-3">KTP Document</h5>
                                            <div class="upload-area">
                                                <input type="file" name="ktp_file" id="ktp_file" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                                            </div>
                                            <div id="ktp_preview" class="preview-area mt-3" style="display: none;">
                                                <i class="fas fa-check-circle text-success"></i>
                                                File selected: <span id="ktp_filename" class="font-weight-bold"></span>
                                            </div>
                                            <div class="ocr-status mt-2 text-primary" style="display: none;">
                                                <i class="fas fa-spinner fa-spin"></i> Processing KTP...
                                            </div>
                                            <div class="ocr-result mt-2 text-success" style="display: none;">
                                                <i class="fas fa-check-circle"></i> KTP processed successfully!
                                            </div>
                                            <div class="ocr-error mt-2 text-danger" style="display: none;">
                                                <i class="fas fa-exclamation-circle"></i> <span>Error processing KTP</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Photo Upload -->
                                    <div class="col-lg-6 mb-4">
                                        <div class="upload-document-box border rounded p-3">
                                            <h5 class="mb-3">Photo</h5>
                                            <div class="upload-area">
                                                <input type="file" name="photo_file" id="photo_file" class="form-control" accept=".jpg,.jpeg,.png">
                                            </div>
                                            <div id="photo_preview" class="preview-area mt-3" style="display: none;">
                                                <i class="fas fa-check-circle text-success"></i>
                                                File selected: <span id="photo_filename" class="font-weight-bold"></span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Diploma Upload -->
                                    <div class="col-lg-6 mb-4">
                                        <div class="upload-document-box border rounded p-3">
                                            <h5 class="mb-3">Diploma</h5>
                                            <div class="upload-area">
                                                <input type="file" name="diploma_file" id="diploma_file" class="form-control" accept=".pdf">
                                            </div>
                                            <div id="diploma_preview" class="preview-area mt-3" style="display: none;">
                                                <i class="fas fa-check-circle text-success"></i>
                                                File selected: <span id="diploma_filename" class="font-weight-bold"></span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Transcript Upload -->
                                    <div class="col-lg-6 mb-4">
                                        <div class="upload-document-box border rounded p-3">
                                            <h5 class="mb-3">Transcript</h5>
                                            <div class="upload-area">
                                                <input type="file" name="transcript_file" id="transcript_file" class="form-control" accept=".pdf">
                                            </div>
                                            <div id="transcript_preview" class="preview-area mt-3" style="display: none;">
                                                <i class="fas fa-check-circle text-success"></i>
                                                File selected: <span id="transcript_filename" class="font-weight-bold"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Employee Number (Auto-generated, readonly) -->
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="true" name="Employee Number"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="empno"
                                        value="{{$data['result']['empno']}}" id="empno"
                                        placeholder="" class="" readonly/>
                                </div>
                                
                                <!-- Empty space for alignment -->
                                <div class="col-lg-6 mb-3"></div>
                                
                                <!-- First Name (Required) -->
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="true" name="First Name"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="first_name"
                                         value="{{ old('first_name', explode(' ', $user->name)[0] ?? '') }}" id="first_name"
                                        placeholder="Enter first name" class=""/>
                                </div>
                                
                                <!-- Last Name (Optional) -->
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Last Name"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="last_name"
                                         value="{{ old('last_name', implode(' ', array_slice(explode(' ', $user->name), 1)) ?? '') }}" id="last_name"
                                        placeholder="Enter last name" class=""/>
                                </div>
                                
                                <!-- Email (Readonly) -->
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="true" name="Email"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="email" name="email"
                                        value="{{$user->email}}" id="email"
                                        placeholder="" class="" readonly/>
                                </div>
                                
                                <!-- Handphone -->
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Phone Number"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="TelephoneNo"
                                        value="{{ old('TelephoneNo', $user->telephone_no ?? '') }}"
                                        id="TelephoneNo"
                                        placeholder="Enter phone number" class=""/>
                                </div>
                                
                                <!-- KTP -->
                                    <x-forms.label :required="false" name="KTP"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="ktp"
                                        value="{{ old('ktp', $user->ktp ?? '') }}"
                                        id="ktp"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="NPWP"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="NPWPNo"
                                        value="{{ old('NPWPNo', $user->npwp_no ?? '') }}"
                                        id="NPWPNo"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Jamsostek"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="JamsostekNo"
                                        value="{{ old('JamsostekNo', $user->jamsostek_no ?? '') }}"
                                        id="JamsostekNo"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Birthday"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="dateOfBirth"
                                        value="{{ old('dateOfBirth', $user->date_of_birth ?? '') }}"
                                        id="dateOfBirth"
                                        placeholder="" class="datepicker" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Birth Place"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="PlaceOfBirth"
                                        value="{{ old('PlaceOfBirth', $user->place_of_birth ?? '') }}"
                                        id="PlaceOfBirth"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Gender"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <select name="Sex" id="Sex" class="form-control">
                                        <option value="">Select Gender</option>
                                        <option value="male" {{ old('Sex', $user->sex ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ old('Sex', $user->sex ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                                    </select>
                                </div>
                                                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Marital Status"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <select name="MaritalStatus" id="MaritalStatus" class="form-control">
                                        <option value="">Select Status</option>
                                        <option value="Single" {{ old('MaritalStatus') == 'Single' ? 'selected' : '' }}>Single</option>
                                        <option value="Married" {{ old('MaritalStatus') == 'Married' ? 'selected' : '' }}>Married</option>
                                        <option value="Divorced" {{ old('MaritalStatus') == 'Divorced' ? 'selected' : '' }}>Divorced</option>
                                    </select>
                                </div>
                                                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Religion"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="Religion"
                                        value="{{ old('Religion') }}"
                                        id="Religion"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Nationality"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="Nationality"
                                        value="{{ old('Nationality', $user->nationality ?? '') }}"
                                        id="Nationality"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Permanent Address"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="PermanentAddress"
                                        value="{{ old('PermanentAddress', $user->permanent_address ?? '') }}"
                                        id="PermanentAddress"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Permanent City"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="PermanentCity"
                                        value="{{ old('PermanentCity', $user->permanent_city ?? '') }}"
                                        id="PermanentCity"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Correspondence Address"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="CorrespondenceAddress"
                                        value="{{ old('CorrespondenceAddress', $user->correspondence_address ?? '') }}"
                                        id="CorrespondenceAddress"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Correspondence City"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="CorrespondenceCity"
                                        value="{{ old('CorrespondenceCity', $user->correspondence_city ?? '') }}"
                                        id="CorrespondenceCity"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Phone Number"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="TelephoneNo"
                                        value="{{ old('TelephoneNo', $user->telephone_no ?? '') }}"
                                        id="TelephoneNo"
                                        placeholder="" class="" />
                                </div>
                                
                                <!-- Additional Details Section -->
                                <div class="col-12 mt-4 mb-3">
                                    <h5 class="f-size-16 text-gray-900 rt-mb-16 border-bottom pb-2">Additional Details</h5>
                                </div>
                                
                                <!-- Mother's Name -->
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Mother's Name"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="mother_name"
                                        value="{{ old('mother_name') }}"
                                        id="mother_name"
                                        placeholder="Enter mother's name" class="" />
                                </div>
                                
                                <!-- Blood Type -->
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Blood Type"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <select name="blood" id="blood" class="form-control">
                                        <option value="">Select Blood Type</option>
                                        <option value="A" {{ old('blood') == 'A' ? 'selected' : '' }}>A</option>
                                        <option value="B" {{ old('blood') == 'B' ? 'selected' : '' }}>B</option>
                                        <option value="AB" {{ old('blood') == 'AB' ? 'selected' : '' }}>AB</option>
                                        <option value="O" {{ old('blood') == 'O' ? 'selected' : '' }}>O</option>
                                    </select>
                                </div>
                                
                                <!-- Weight -->
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Weight (kg)"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="weight"
                                        value="{{ old('weight') }}"
                                        id="weight"
                                        placeholder="Enter weight in kg" class="" />
                                </div>
                                
                                <!-- Height -->
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Height (cm)"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="height"
                                        value="{{ old('height') }}"
                                        id="height"
                                        placeholder="Enter height in cm" class="" />
                                </div>
                                
                                <!-- Ethnic -->
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Ethnic"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="ethnic"
                                        value="{{ old('ethnic') }}"
                                        id="ethnic"
                                        placeholder="Enter ethnic" class="" />
                                </div>
                                
                                <!-- Passport (Optional) -->
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Passport Number"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="passport"
                                        value="{{ old('passport') }}"
                                        id="passport"
                                        placeholder="Enter passport number" class="" />
                                </div>
                                
                                <!-- Tax Number (Optional) -->
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Tax Number"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="tax"
                                        value="{{ old('tax') }}"
                                        id="tax"
                                        placeholder="Enter tax number" class="" />
                                </div>
                                
                                <!-- Bank Information Section -->
                                <div class="col-12 mt-4 mb-3">
                                    <h5 class="f-size-16 text-gray-900 rt-mb-16 border-bottom pb-2">Bank Information</h5>
                                </div>
                                
                                <!-- Bank Name -->
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Bank Name"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="bank_name"
                                        value="{{ old('bank_name') }}"
                                        id="bank_name"
                                        placeholder="Enter bank name" class="" />
                                </div>
                                
                                <!-- Bank Account Number -->
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Account Number"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="bank_account"
                                        value="{{ old('bank_account') }}"
                                        id="bank_account"
                                        placeholder="Enter account number" class="" />
                                </div>
                                
                                <!-- Account Name -->
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Account Name"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="account_name"
                                        value="{{ old('account_name') }}"
                                        id="account_name"
                                        placeholder="Enter account name" class="" />
                                </div>
                                
                                <!-- Bank Code -->
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Bank Code"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="bank_code"
                                        value="{{ old('bank_code') }}"
                                        id="bank_code"
                                        placeholder="Enter bank code" class="" />
                                </div>
                                
                                <!-- Bank Address -->
                                <div class="col-lg-12 mb-3">
                                    <x-forms.label :required="false" name="Bank Address"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <textarea name="bank_address" id="bank_address" rows="3" class="form-control" placeholder="Enter bank address">{{ old('bank_address') }}</textarea>
                                </div>
                                
                                <!-- Document Upload Section -->
                                <!-- <div class="col-12 mb-4">
                                    <h4 class="f-size-16 text-gray-900 rt-mb-16">Required Documents</h4>
                                    <p class="text-muted mb-3">Please upload all required documents to complete your employee profile.</p>
                                </div> -->
                                
                                <!-- Show uploaded documents if any -->
                                <!-- @if($documentsUploaded && !empty($uploadedDocuments))
                                    <div class="col-12 mb-4">
                                        <div class="alert alert-success">
                                            <h6><i class="fas fa-check-circle me-2"></i>Documents Already Uploaded</h6>
                                            <div class="row mt-3">
                                                @foreach(['ktp_file' => 'KTP/ID Card', 'photo_file' => 'Profile Photo', 'diploma_file' => 'Diploma', 'transcript_file' => 'Transcript'] as $key => $label)
                                                    @if(isset($uploadedDocuments[$key]))
                                                        <div class="col-md-3 mb-2">
                                                            @php
                                                                $filename = basename($uploadedDocuments[$key]);
                                                            @endphp
                                                            <a href="{{ route('employee.documents.view', $filename) }}" 
                                                               target="_blank" class="btn btn-sm btn-success w-100"
                                                               title="View {{ $label }}">
                                                                <i class="fas fa-eye me-1"></i>{{ $label }}
                                                            </a>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle me-1"></i>
                                                You can upload new documents below to replace the existing ones.
                                            </small>
                                        </div>
                                    </div>
                                @endif -->
                                
                                <!-- KTP Upload -->
                                <!-- <div class="col-lg-6 mb-4">
                                    <div class="upload-document-box border rounded p-3">
                                        <x-forms.label :required="true" name="KTP/ID Card"
                                            class="body-font-4 d-block text-gray-900 rt-mb-8" />
                                        <div class="upload-area">
                                            <input type="file" name="ktp_file" id="ktp_file" class="form-control mb-2" accept=".jpg,.jpeg,.png" 
                                                   {{ !$documentsUploaded || !isset($uploadedDocuments['ktp_file']) ? 'required' : '' }}>
                                            <small class="text-muted d-block">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Upload scan/photo of your ID card (JPG, PNG only, max 2MB)
                                                @if($documentsUploaded && isset($uploadedDocuments['ktp_file']))
                                                    <br><strong>Current: Already uploaded</strong>
                                                @endif
                                            </small>
                                            <div class="ocr-status mt-2" style="display: none;">
                                                <div class="alert alert-info">
                                                    <i class="fas fa-spinner fa-spin me-2"></i>
                                                    <span>Processing KTP data...</span>
                                                </div>
                                            </div>
                                            <div class="ocr-result mt-2" style="display: none;">
                                                <div class="alert alert-success">
                                                    <i class="fas fa-check-circle me-2"></i>
                                                    <span>KTP data extracted successfully!</span>
                                                </div>
                                            </div>
                                            <div class="ocr-error mt-2" style="display: none;">
                                                <div class="alert alert-danger">
                                                    <i class="fas fa-exclamation-circle me-2"></i>
                                                    <span></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="preview-area mt-2" id="ktp_preview" style="display: none;">
                                            <small class="text-success">
                                                <i class="fas fa-check-circle me-1"></i>
                                                File selected: <span id="ktp_filename"></span>
                                            </small>
                                        </div>
                                    </div>
                                </div> -->
                                
                                <!-- Photo Upload -->
                                <!-- <div class="col-lg-6 mb-4">
                                    <div class="upload-document-box border rounded p-3">
                                        <x-forms.label :required="true" name="Profile Photo"
                                            class="body-font-4 d-block text-gray-900 rt-mb-8" />
                                        <div class="upload-area">
                                            <input type="file" name="photo_file" id="photo_file" class="form-control mb-2" accept=".jpg,.jpeg,.png" 
                                                   {{ !$documentsUploaded || !isset($uploadedDocuments['photo_file']) ? 'required' : '' }}>
                                            <small class="text-muted d-block">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Upload your professional photo (JPG, PNG, max 2MB)
                                                @if($documentsUploaded && isset($uploadedDocuments['photo_file']))
                                                    <br><strong>Current: Already uploaded</strong>
                                                @endif
                                            </small>
                                        </div>
                                        <div class="preview-area mt-2" id="photo_preview" style="display: none;">
                                            <small class="text-success">
                                                <i class="fas fa-check-circle me-1"></i>
                                                File selected: <span id="photo_filename"></span>
                                            </small>
                                        </div>
                                    </div>
                                </div> -->
                                
                                <!-- Diploma Upload -->
                                <!-- <div class="col-lg-6 mb-4">
                                    <div class="upload-document-box border rounded p-3">
                                        <x-forms.label :required="true" name="Diploma/Certificate"
                                            class="body-font-4 d-block text-gray-900 rt-mb-8" />
                                        <div class="upload-area">
                                            <input type="file" name="diploma_file" id="diploma_file" class="form-control mb-2" accept=".jpg,.jpeg,.png,.pdf" 
                                                   {{ !$documentsUploaded || !isset($uploadedDocuments['diploma_file']) ? 'required' : '' }}>
                                            <small class="text-muted d-block">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Upload scan/photo of your diploma (JPG, PNG, PDF, max 2MB)
                                                @if($documentsUploaded && isset($uploadedDocuments['diploma_file']))
                                                    <br><strong>Current: Already uploaded</strong>
                                                @endif
                                            </small>
                                        </div>
                                        <div class="preview-area mt-2" id="diploma_preview" style="display: none;">
                                            <small class="text-success">
                                                <i class="fas fa-check-circle me-1"></i>
                                                File selected: <span id="diploma_filename"></span>
                                            </small>
                                        </div>
                                    </div>
                                </div> -->
                                
                                <!-- Transcript Upload -->
                                <!-- <div class="col-lg-6 mb-4">
                                    <div class="upload-document-box border rounded p-3">
                                        <x-forms.label :required="true" name="Academic Transcript"
                                            class="body-font-4 d-block text-gray-900 rt-mb-8" />
                                        <div class="upload-area">
                                            <input type="file" name="transcript_file" id="transcript_file" class="form-control mb-2" accept=".jpg,.jpeg,.png,.pdf" 
                                                   {{ !$documentsUploaded || !isset($uploadedDocuments['transcript_file']) ? 'required' : '' }}>
                                            <small class="text-muted d-block">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Upload scan/photo of your academic transcript (JPG, PNG, PDF, max 2MB)
                                                @if($documentsUploaded && isset($uploadedDocuments['transcript_file']))
                                                    <br><strong>Current: Already uploaded</strong>
                                                @endif
                                            </small>
                                        </div>
                                        <div class="preview-area mt-2" id="transcript_preview" style="display: none;">
                                            <small class="text-success">
                                                <i class="fas fa-check-circle me-1"></i>
                                                File selected: <span id="transcript_filename"></span>
                                            </small>
                                        </div>
                                    </div>
                                </div> -->
                            </div>
                            
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary btn-lg px-5">
                                    <i class="fas fa-save me-2"></i>
                                    Submit Employee Details & Documents
                                </button>
                                <p class="text-muted mt-2 mb-0">
                                    <small>
                                        <i class="fas fa-info-circle me-1"></i>
                                        Make sure all information is correct and all documents are uploaded before submitting.
                                    </small>
                                </p>
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="dashboard-footer text-center body-font-4 text-gray-500">
            <x-website.footer-copyright />
        </div>
    </div>


@endsection

@section('frontend_links')
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/bootstrap-datepicker.min.css">
    <!-- >=>Leaflet Map<=< -->
    <x-map.leaflet.map_links />
    <x-map.leaflet.autocomplete_links />
    @include('map::links')
    <style>
        .ck-editor__editable_inline {
            min-height: 300px;
        }

        .w-100-percent {
            width: 100% !important;
        }

        #jobrole #basic-addon1 {
            width: 50px !important;
            margin-left: 28px !important;
        }

        .border-cutom {
            border-radius: 5px 0 0 5px !important;
        }

        .input-group-text-custom {
            max-height: 48px;
            padding: 12px;
            background-color: #e9ecef;
            border-radius: 0 5px 5px 0;
        }

        .has-badge-cutom {
            top: 34% !important;
        }

        /* Upload Document Styles */
        .upload-document-box {
            background: #f8f9fa;
            border: 2px dashed #dee2e6 !important;
            transition: all 0.3s ease;
        }

        .upload-document-box:hover {
            border-color: #007bff !important;
            background: #f0f8ff;
        }

        .upload-document-box input[type="file"] {
            border: 1px solid #ced4da;
            border-radius: 4px;
            padding: 8px 12px;
            background: white;
            cursor: pointer;
        }

        .upload-document-box input[type="file"]:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .upload-area {
            position: relative;
        }

        .preview-area {
            padding: 8px;
            background: rgba(40, 167, 69, 0.1);
            border-radius: 4px;
        }

        /* Fix cursor and interaction issues */
        label {
            cursor: default !important;
        }

        label.pointer {
            cursor: default !important;
        }

        .form-control, .form-select {
            cursor: text !important;
        }

        input[type="file"] {
            cursor: pointer !important;
        }

        /* Ensure form fields are clickable */
        .dashboard-account-setting-item input,
        .dashboard-account-setting-item select,
        .dashboard-account-setting-item textarea {
            pointer-events: auto !important;
            position: relative;
            z-index: 1;
        }
    </style>


    <style>
        .mymap {
            border-radius: 12px;
            z-index: 999;
        }
    </style>
@endsection

@section('frontend_scripts')
    @livewireScripts
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="{{ asset('frontend/assets/js/bootstrap-datepicker.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.select21').select2();
            
            // Initialize datepicker for Birthday field
            $('.datepicker').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                todayHighlight: true,
                orientation: 'bottom auto',
                endDate: new Date() // Prevent future dates
            });

            // File upload preview functionality
            function setupFileUpload(fileInputId, previewId, filenameSpanId) {
                $('#' + fileInputId).on('change', function() {
                    const file = this.files[0];
                    const previewDiv = $('#' + previewId);
                    const filenameSpan = $('#' + filenameSpanId);
                    
                    if (file) {
                        // Check file size (2MB = 2097152 bytes)
                        if (file.size > 2097152) {
                            alert('File size must be less than 2MB');
                            this.value = '';
                            previewDiv.hide();
                            return;
                        }
                        
                        // Show preview
                        filenameSpan.text(file.name);
                        previewDiv.show();
                    } else {
                        previewDiv.hide();
                    }
                });
            }

            // Setup file uploads
            setupFileUpload('ktp_file', 'ktp_preview', 'ktp_filename');
            setupFileUpload('photo_file', 'photo_preview', 'photo_filename');

            // Setup OCR processing for KTP
            $('#ktp_file').on('change', function() {
                const file = this.files[0];
                if (file) {
                    if (file.size > 2 * 1024 * 1024) {
                        alert('File size must be less than 2MB');
                        $(this).val('');
                        return;
                    }

                    // Clear previous OCR data when new file is selected
                    clearOcrData();

                    // Show processing status
                    $('.ocr-status').show();
                    $('.ocr-result, .ocr-error').hide();

                    // Create form data
                    const formData = new FormData();
                    formData.append('ktp_file', file);

                    // Send to OCR endpoint
                    $.ajax({
                        url: '{{ route("api.ocr.process") }}',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                // Show success message
                                $('.ocr-status').hide();
                                $('.ocr-result').show();
                                $('.ocr-error').hide();

                                // Auto-fill form fields with new data
                                const data = response.data;
                                if (data.nik) $('#ktp').val(data.nik);
                                if (data.name) $('#name').val(data.name);
                                if (data.place_of_birth) $('#PlaceOfBirth').val(data.place_of_birth);
                                if (data.date_of_birth) $('#dateOfBirth').val(data.date_of_birth);
                                if (data.gender) $('#Sex').val(data.gender);
                                if (data.address) $('#PermanentAddress').val(data.address);
                                if (data.religion) $('#Religion').val(data.religion);
                                if (data.marital_status) $('#MaritalStatus').val(data.marital_status);
                                if (data.nationality) $('#Nationality').val(data.nationality);
                            } else {
                                // Show error message
                                $('.ocr-status').hide();
                                $('.ocr-result').hide();
                                $('.ocr-error').show().find('span').text(response.message || 'Failed to process KTP');
                            }
                        },
                        error: function(xhr) {
                            // Show error message
                            $('.ocr-status').hide();
                            $('.ocr-result').hide();
                            $('.ocr-error').show().find('span').text('Error processing KTP: ' + (xhr.responseJSON?.message || 'Unknown error'));
                        }
                    });
                } else {
                    // If no file selected, clear OCR data
                    clearOcrData();
                    $('.ocr-status, .ocr-result, .ocr-error').hide();
                }
            });

            // Function to clear previous OCR data
            function clearOcrData() {
                // Clear KTP-related fields that should be reset when new KTP is uploaded
                $('#ktp').val('');
                $('#PlaceOfBirth').val('');
                $('#dateOfBirth').val('');
                $('#Sex').val('');
                $('#PermanentAddress').val('');
                $('#Religion').val('');
                $('#MaritalStatus').val('');
                $('#Nationality').val('');
                
                // Note: We don't clear name as it might be pre-filled from user data
                // But if you want to clear name too, uncomment the line below:
                $('#name').val('');
                
                console.log('Previous OCR data cleared');
            }
            setupFileUpload('diploma_file', 'diploma_preview', 'diploma_filename');
            setupFileUpload('transcript_file', 'transcript_preview', 'transcript_filename');

            // Form validation
            $('form').on('submit', function(e) {
                let isValid = true;
                const requiredFiles = ['ktp_file', 'photo_file', 'diploma_file', 'transcript_file'];
                
                requiredFiles.forEach(function(fileId) {
                    const fileInput = $('#' + fileId)[0];
                    if (!fileInput.files || !fileInput.files[0]) {
                        isValid = false;
                        alert('Please upload ' + fileId.replace('_file', '').replace('_', ' ').toUpperCase() + ' file');
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                    return false;
                }

                // Show loading state
                $(this).find('button[type="submit"]').prop('disabled', true).html(
                    '<i class="fas fa-spinner fa-spin me-2"></i>Uploading...'
                );
            });
        });

        window.addEventListener('render-select2', event => {
            console.log('fired');
            $('.select21').select2();
        })
    </script>
    @stack('js')
    <script src="{{ asset('backend/plugins/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/bootstrap-datepicker.min.js') }}"></script>
    @if (app()->getLocale() == 'ar')
        <script
            src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.ar.min.js
                                                                                                                                    ">
        </script>
    @endif
@endsection
