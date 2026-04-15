@extends('frontend.layouts.app')

@section('title')
    {{ __('Post Job (Image)') }}
@endsection

@section('main')
    <div class="dashboard-wrapper">
        <div class="container">
            <div class="row">
                {{-- Sidebar --}}
                <x-website.company.sidebar />
                <div class="col-lg-9">
                    <div class="dashboard-right">
                        <div class="dashboard-right-header">
                            <span class="sidebar-open-nav">
                                <i class="ph-list"></i>
                            </span>
                        </div>
                        <h2 class="tw-text-2xl tw-font-medium tw-text-[#18191C] tw-mb-8">
                            {{ __('Post Job (Image)') }}
                        </h2>
                        <div class="alert alert-info mb-4">
                            <i class="fas fa-info-circle"></i>
                            <strong>{{ __('Quick Job Post') }}:</strong> 
                            {{ __('Simply upload a job image and click "Post Job". The job will be created with default settings.') }}
                        </div>
                        
                        <form action="{{ route('company.job.store.image') }}" method="POST" class="rt-from" enctype="multipart/form-data">
                            @csrf
                            <div class="post-job-item rt-mb-15 tw-w-full tw-overflow-hidden">
                                {{-- Job Image Upload --}}
                                <div class="row rt-mb-20">
                                    <div class="col-lg-12">
                                        <h4 class="f-size-18 ft-wt-5 rt-mb-20 lh-1">{{ __('Upload Job Image') }}</h4>
                                        <div class="custom-file-upload">
                                            <input type="file" name="image" id="job_image" accept="image/*" 
                                                class="form-control @error('image') is-invalid @enderror" required>
                                            <label for="job_image" class="upload-label">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                                <span><strong>{{ __('Choose job image (Required)') }}</strong></span>
                                                <span>{{ __('Drag & drop or click to upload') }}</span>
                                            </label>
                                            <div id="image-preview" style="display: none; margin-top: 15px;">
                                                <img id="preview-img" src="" alt="Preview" style="max-width: 300px; max-height: 200px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                                            </div>
                                        </div>
                                        @error('image')
                                            <span class="error invalid-feedback">{{ $message }}</span>
                                        @enderror
                                        <small class="text-muted">{{ __('Upload an image for your job posting. Recommended size: 1200x600px. Max file size: 2MB.') }}</small>
                                    </div>
                                </div>

                                <div class="alert alert-light">
                                    <h5><i class="fas fa-magic"></i> {{ __('Auto Generated Settings:') }}</h5>
                                    <ul class="mb-0">
                                        <li>{{ __('Title: Job Opportunity') }}</li>
                                        <li>{{ __('Status: ') }}{{ setting('job_auto_approved') ? __('Active') : __('Pending Approval') }}</li>
                                        <li>{{ __('Application Method: Through Platform') }}</li>
                                        <li>{{ __('Deadline: ') }}{{ setting('job_deadline_expiration_limit') }}{{ __(' days from now') }}</li>
                                    </ul>
                                </div>

                                <div class="post-job-item rt-mb-15 tw-w-full tw-overflow-hidden">
                                    <button type="submit" class="btn btn-primary rt-mr-10 btn-lg">
                                        <span class="button-content-wrapper ">
                                            <span class="button-icon align-icon-right">
                                                <i class="ph-arrow-right"></i>
                                            </span>
                                            <span class="button-text">
                                                {{ __('Post Job') }}
                                            </span>
                                        </span>
                                    </button>
                                    <a href="{{ route('company.dashboard') }}" class="btn btn-outline-secondary btn-lg">
                                        {{ __('Cancel') }}
                                    </a>
                                    <small class="text-muted d-block mt-2">{{ __('Only image upload is required. Job will be created with default settings.') }}</small>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
    <style>
        /* Job Image Upload Styling */
        .custom-file-upload {
            position: relative;
            border: 3px dashed #0066cc;
            border-radius: 12px;
            padding: 40px;
            text-align: center;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            cursor: pointer;
        }

        .custom-file-upload:hover {
            border-color: #004499;
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,102,204,0.2);
        }

        .custom-file-upload input[type="file"] {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            top: 0;
            left: 0;
        }

        .upload-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
            cursor: pointer;
            color: #0066cc;
            font-size: 18px;
            font-weight: 500;
            pointer-events: none;
        }

        .upload-label i {
            font-size: 64px;
            color: #0066cc;
            animation: bounce 2s infinite;
        }

        .custom-file-upload.dragover {
            border-color: #004499;
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            transform: scale(1.02);
        }

        .custom-file-upload.has-file {
            border-color: #28a745;
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        }

        .custom-file-upload.has-file .upload-label i {
            color: #28a745;
            animation: none;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }

        .alert-info {
            border-left: 4px solid #0066cc;
            background-color: #e3f2fd;
            border-color: #bbdefb;
        }

        .alert-light {
            background-color: #f8f9fa;
            border-color: #dee2e6;
            border-left: 4px solid #6c757d;
        }

        #image-preview {
            text-align: center;
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
@endsection

@section('frontend_scripts')
    <script>
        $(document).ready(function() {
            // Image upload preview and drag & drop
            $('#job_image').on('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#preview-img').attr('src', e.target.result);
                        $('#image-preview').show();
                        $('.upload-label span').first().html('<strong>{{ __("Image selected! Ready to post job.") }}</strong>');
                        $('.upload-label i').removeClass('fa-cloud-upload-alt').addClass('fa-check-circle');
                        $('.custom-file-upload').addClass('has-file');
                    };
                    reader.readAsDataURL(file);
                } else {
                    $('#image-preview').hide();
                    $('.upload-label span').first().html('<strong>{{ __("Choose job image (Required)") }}</strong>');
                    $('.upload-label i').removeClass('fa-check-circle').addClass('fa-cloud-upload-alt');
                    $('.custom-file-upload').removeClass('has-file');
                }
            });

            // Add drag and drop functionality
            $('.custom-file-upload').on('dragover', function(e) {
                e.preventDefault();
                $(this).addClass('dragover');
            }).on('dragleave', function(e) {
                e.preventDefault();
                $(this).removeClass('dragover');
            }).on('drop', function(e) {
                e.preventDefault();
                $(this).removeClass('dragover');
                
                const files = e.originalEvent.dataTransfer.files;
                if (files.length > 0) {
                    $('#job_image')[0].files = files;
                    $('#job_image').trigger('change');
                }
            });
        });
    </script>
@endsection