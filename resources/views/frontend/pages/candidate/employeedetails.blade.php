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
                        @if($data['success'])
                        <form action="{{ route('candidate.employeedetailsupdate') }}" method="POST">
                            @csrf
                        <div class="dashboard-account-setting-item">
                            <div class="row">
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Employee Number"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="empno"
                                        value="{{$data['result']['empno']}}" id="empno"
                                        placeholder="" class="" readonly />
                                </div>
                                <div class="col-lg-6 mb-3">
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="name"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="name"
                                         value="{{$user->name}}" id="name"
                                        placeholder="" class="" readonly/>
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Email"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="email"
                                        value="{{$user->email}}" id="email"
                                        placeholder="" class="" readonly/>
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="KTP"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="ktp"
                                        value="{{$data['result']['personal_data']['ktp']}}" id="ktp"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="NPWP"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="NPWPNo"
                                        value="{{$data['result']['personal_data']['npwp']}}" id="NPWPNo"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Jamsostek"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="JamsostekNo"
                                        value="{{$data['result']['personal_data']['jamsostek']}}" id="JamsostekNo"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Birthday"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="dateOfBirth"
                                        value="{{$data['result']['personal_data']['birthday']}}" id="dateOfBirth"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Birth Place"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="PlaceOfBirth"
                                        value="{{$data['result']['personal_data']['birthday_place']}}" id="PlaceOfBirth"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Gender"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="Sex"
                                        value="{{$data['result']['personal_data']['sex']}}" id="Sex"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Marital Status"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="MaritalStatus"
                                        value="{{$data['result']['personal_data']['marital_status']}}" id="MaritalStatus"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Religion"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="Religion"
                                        value="{{$data['result']['personal_data']['religion']}}" id="Religion"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Nationality"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="Nationality"
                                        value="{{$data['result']['personal_data']['nationality']}}" id="Nationality"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Permanent Address"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="PermanentAddress"
                                        value="{{$data['result']['personal_data']['permanent_address']}}" id="PermanentAddress"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Permanent City"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="PermanentCity"
                                        value="{{$data['result']['personal_data']['permanent_city']}}" id="PermanentCity"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Correspondence Address"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="CorrespondenceAddress"
                                        value="{{$data['result']['personal_data']['correspondence_address']}}" id="CorrespondenceAddress"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Correspondence City"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="CorrespondenceCity"
                                        value="{{$data['result']['personal_data']['correspondence_city']}}" id="CorrespondenceCity"
                                        placeholder="" class="" />
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <x-forms.label :required="false" name="Phone Number"
                                        class="pointer body-font-4 d-block text-gray-900 rt-mb-8" />
                                    <x-forms.input type="text" name="TelephoneNo"
                                        value="{{$data['result']['personal_data']['no_handphone']}}" id="TelephoneNo"
                                        placeholder="" class="" />
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary mt-4">
                                Update
                            </button>
                        </form>
                        @endif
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
