{{-- For testing environment  --}}
@if (config('diangraha.testing_mode'))
    @php
        $headerCountries = Modules\Location\Entities\Country::select('id', 'name', 'slug', 'icon')->active()->get();
        $headerCurrencies = Modules\Currency\Entities\Currency::all();
        $languages = loadLanguage();
        $defaultLanguage = Modules\Language\Entities\Language::where('code', config('diangraha.default_language'))->first();
    @endphp
@endif
{{-- For testing environment --}}

<header class="header rt-fixed-top">
    <div class="n-header">
        <div class="n-header--top relative">
            @auth('user')
                @if (!authUser()->status)
                    <div class="alert alert-danger" role="alert">
                        <div class="container tw-px-0">
                            <div class="rt-ml-13">
                                {{ __('your_account_is_not_active_please_wait_until_the_account_is_activated_by_admin') }}
                            </div>
                        </div>
                    </div>
                @endif
            @endauth
            
            <style>
                @media (min-width: 992px) {
                    .n-header--bottom {
                        position: absolute;
                        top: 0;
                        width: 100%;
                        background: transparent !important;
                        box-shadow: none !important;
                        padding-top: 28px !important; /* Adjusted to keep buttons vertically aligned with taller navbar */
                        pointer-events: none;
                        z-index: 50;
                    }
                    .n-header--bottom__right {
                        pointer-events: auto; /* Ensure buttons remain clickable */
                    }
                    .n-header--bottom__left {
                        display: none !important; /* Hide empty left side */
                    }
                    .n-header--top {
                        padding-top: 20px !important;
                        padding-bottom: 40px !important; /* Memperbesar navbar agak kebawah */
                        background-color: #fff !important; /* Force white background for all pages */
                    }
                    /* Ensure the header wrap itself is consistent */
                    .header.rt-fixed-top {
                        background-color: #fff !important;
                        border-bottom: 1px solid #eef2f5;
                    }
                    .n-header--top__left.main-menu {
                        padding-left: 250px; /* Space for the absolute logo */
                    }
                    ul.menu-active-classes {
                        display: flex;
                        gap: 30px; /* Ruang untuk home, dll agak diperbesar */
                    }
                }
            </style>

            <div class="container tw-px-0 position-relative">
                <!-- Desktop Logo Positioned Far Left, but aligned with container edge -->
                <a href="{{ route('website.home') }}" class="brand-logo position-absolute d-none d-lg-block" style="top: -10px; left: 0px; z-index: 100;">
                    <img src="{{ asset('uploads/app/logo/New Logo Biru-Kuning.png') }}" style="max-height: 85px; width: auto;" alt="">
                </a>
                
                <div class="d-flex justify-content-between align-items-center">
                    <div class="n-header--top__left main-menu">
                        <div
                            class="mbl-top d-flex align-items-center justify-content-between container position-relative d-lg-none">
                            <div class="d-flex align-items-center">
                                <a href="{{ route('website.home') }}" class="brand-logo">
                                    <img src="{{ asset('uploads/app/logo/Logo Cari Karir 3.png') }}" style="max-height: 50px; width: auto;" alt="">
                                </a>
                            </div>

                            <div class="">
                                <div class="d-flex align-items-center ">
                                    <div class="search-icon d-lg-none">
                                        <svg id="mblSearchIcon" width="24" height="24" viewBox="0 0 24 24"
                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M11 19C15.4183 19 19 15.4183 19 11C19 6.58172 15.4183 3 11 3C6.58172 3 3 6.58172 3 11C3 15.4183 6.58172 19 11 19Z"
                                                stroke="#18191C" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path d="M20.9999 21L16.6499 16.65" stroke="#18191C" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                    
                                    @auth('user')
                                        <ul
                                            class="custom-border list-unstyled d-flex align-items-center justify-content-end">
                                            @if (auth()->user()->role == 'company')
                                                <x-website.company.notifications-component />
                                            @endif

                                            @if (auth()->user()->role == 'candidate')
                                                <x-website.candidate.notifications-component />
                                            @endif

                                            @company
                                                <li class="relative">
                                                    <a href="{{ route('user.dashboard') }} " class="candidate-profile p-0">
                                                        <img src="{{ auth()->check() ? auth()->user()?->company?->logo_url : '' }}"
                                                            alt="">
                                                    </a>
                                                </li>
                                            @else
                                                <li class="relative">
                                                    <a href="{{ route('user.dashboard') }} " class="candidate-profile p-0">
                                                        <img src="{{ auth()->check() ? auth()->user()?->candidate?->photo : '' }}"
                                                            alt="">

                                                    </a>
                                                </li>
                                            @endcompany

                                            @if (!request()->is('email/verify'))
                                                @if (auth()->user()->role !== 'company' && auth()->user()->role !== 'candidate')
                                                    <li>
                                                        <a href="{{ route('company.job.create') }}">
                                                            <button class="btn btn-primary">
                                                                {{ __('post_job') }}
                                                            </button>
                                                        </a>
                                                    </li>
                                                @endif
                                            @endif

                                            @if (request()->is('email/verify'))
                                                <li>
                                                    <a href="{{ route('logout') }}"
                                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                        <button class="btn btn-primary">
                                                            {{ __('log_out') }}
                                                        </button>
                                                    </a>
                                                </li>
                                                <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                                    class="d-none">
                                                    @csrf
                                                </form>
                                            @endif
                                        </ul>
                                    @endauth

                                    @guest
                                        <ul class="list-unstyled">
                                            <li>
                                                <a href="{{ route('company.job.create') }}"
                                                    class="btn btn-primary text-white"
                                                    style="padding:12px 24px !important;">{{ __('post_a_job') }}
                                                </a>
                                            </li>
                                        </ul>
                                    @endguest
                                </div>
                            </div>
                        </div>
                        @if (auth('user')->check())
                            @if (authUser()->role == 'company')
                                <div class="container">
                                    <ul class="menu-active-classes">
                                        @if (isset($company_menu_lists))
                                            @foreach ($company_menu_lists as $company_menu_list)
                                                <li class="menu-item">
                                                    @php
                                                        // Check if the URL starts with "http" or "https" to identify external links
                                                        $isExternalLink = Str::startsWith($company_menu_list['url'], ['http://', 'https://']);
                                                    @endphp
                                                    <a href="{{ $company_menu_list['url'] }}"
                                                        @if ($isExternalLink) target="_blank" @endif
                                                        class="{{ urlMatch(url()->current(), url($company_menu_list['url'])) ? 'text-primary active' : '' }}">
                                                        @if ($company_menu_list['title'])
                                                            {{ $company_menu_list['title'] }}
                                                        @else
                                                            @if ($company_menu_list['en_title'])
                                                                {{ $company_menu_list['en_title'] }}
                                                            @endif
                                                        @endif
                                                    </a>
                                                </li>
                                            @endforeach
                                        @endif
                                    </ul>
                                    <div class="tw-mb-post-job">
                                        <a href="{{ route('company.job.create') }}">
                                            <button class="btn btn-primary">
                                                {{ __('post_job') }}
                                            </button>
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="container">
                                    <ul class="menu-active-classes ">
                                        @if (isset($candidate_menu_lists))
                                            @foreach ($candidate_menu_lists as $candidate_menu_list)
                                                <li class="menu-item">
                                                    @php
                                                        // Check if the URL starts with "http" or "https" to identify external links
                                                        $isExternalLink = Str::startsWith($candidate_menu_list['url'], ['http://', 'https://']);
                                                    @endphp
                                                    <a href="{{ $candidate_menu_list['url'] }}"
                                                        @if ($isExternalLink) target="_blank" @endif
                                                        class="{{ urlMatch(url()->current(), url($candidate_menu_list['url'])) ? 'text-primary active' : '' }}">
                                                        @if ($candidate_menu_list['title'])
                                                            {{ $candidate_menu_list['title'] }}
                                                        @else
                                                            @if ($candidate_menu_list['en_title'])
                                                                {{ $candidate_menu_list['en_title'] }}
                                                            @endif
                                                        @endif
                                                    </a>
                                                </li>
                                            @endforeach
                                        @endif
                                    </ul>
                                </div>
                            @endif
                        @else
                            <div class="container">
                                <ul class="menu-active-classes">
                                    @if (isset($public_menu_lists))
                                        @foreach ($public_menu_lists as $public_menu_list)
                                            <li class="menu-item">
                                                @php
                                                    // Check if the URL starts with "http" or "https" to identify external links
                                                    $isExternalLink = Str::startsWith($public_menu_list['url'], ['http://', 'https://']);
                                                @endphp
                                                <a href="{{ $public_menu_list['url'] }}"
                                                    @if ($isExternalLink) target="_blank" @endif
                                                    class="{{ urlMatch(url()->current(), url($public_menu_list['url'])) ? 'text-primary active' : '' }}">
                                                    @if ($public_menu_list['title'])
                                                        {{ $public_menu_list['title'] }}
                                                    @else
                                                        @if ($public_menu_list['en_title'])
                                                            {{ $public_menu_list['en_title'] }}
                                                        @endif
                                                    @endif
                                                </a>
                                            </li>
                                        @endforeach
                                    @endif
                                </ul>
                            </div>
                        @endif
                    <div class="mobile-menu">
                        <div class="menu-click tw-pe-3">
                            <button class="effect1">
                                <span></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Header top -->
        <div class="n-header--bottom">
            <div class="container position-relative">
                <div class="d-flex tw-gap-3 tw-items-center">
                    <div class="n-header--bottom__left d-flex align-items-center">
                        <!-- Desktop Logo is absolutely positioned above -->
                        <!--<form action="{{ route('website.job') }}" method="GET" id="search-form"
                            class="mx-width-300 d-lg-block d-none">
                            <div class="search-box form-item position-relative">
                                <input name="keyword" class="global_header_search search-input w-100" type="text"
                                    placeholder="{{ __('job_title_keyword') }}" value="{{ request('keyword') }}"
                                    id="global_search">
                                <svg class="position-absolute" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M11 19C15.4183 19 19 15.4183 19 11C19 6.58172 15.4183 3 11 3C6.58172 3 3 6.58172 3 11C3 15.4183 6.58172 19 11 19Z"
                                        stroke="#0A65CC" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M21 20.9999L16.65 16.6499" stroke="#0A65CC" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <span id="autocomplete_job_results"></span>

                            </div>
                        </form> -->
                    </div>

                    <div class="n-header--bottom__right">
                        <div class="d-flex align-items-center ">
                            <div class="search-icon tw-ml-2 d-lg-none !tw-cursor-pointer">
                                <svg id="searchIcon" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M11 19C15.4183 19 19 15.4183 19 11C19 6.58172 15.4183 3 11 3C6.58172 3 3 6.58172 3 11C3 15.4183 6.58172 19 11 19Z"
                                        stroke="#18191C" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M20.9999 21L16.6499 16.65" stroke="#18191C" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="togglesearch ">
                                <form action="{{ route('website.job') }}" method="GET" id="search-form"
                                    class="shadow px-md-5 py-md-3 p-3 !tw-bg-white rounded w-sm-75 w-100">
                                    <div class="search-box form-item position-relative">
                                        <input name="keyword" class="search-input w-100" type="text"
                                            placeholder="{{ __('job_title_keyword') }}"
                                            value="{{ request('keyword') }}" id="global_search">
                                        <svg class="position-absolute" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M11 19C15.4183 19 19 15.4183 19 11C19 6.58172 15.4183 3 11 3C6.58172 3 3 6.58172 3 11C3 15.4183 6.58172 19 11 19Z"
                                                stroke="#0A65CC" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path d="M21 20.9999L16.65 16.6499" stroke="#0A65CC" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                </form>
                            </div>
                            @auth('user')
                                <ul
                                    class="list-unstyled tw-gap-6 tw-flex tw-items-center tw-justify-between">

                                    @if (auth()->user()->role == 'company')
                                        <x-website.company.notifications-component />
                                    @endif
                                    @if (auth()->user()->role == 'candidate')
                                        <x-website.candidate.notifications-component />
                                    @endif

                                    <x-website.company.message-component />

                                    <div class="dropdown dropstart">
                                        <a href="javascript:void(0)" class="candidate-profile position-relative"
                                            id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                            @company
                                                <img src="{{ auth()->user()->company->logo_url }}" alt="">
                                            @else
                                                <img src="{{ auth()->user()->candidate->photo }}" alt="">
                                                @if (auth()->user()->candidate->status == 'available')
                                                    <span class="available-alert-header">
                                                        <svg class="circle" width="14" height="14"
                                                            viewBox="0 0 14 14" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <circle cx="7" cy="7" r="6"
                                                                fill="#2ecc71" stroke="white" stroke-width="2">
                                                            </circle>
                                                        </svg>
                                                    </span>
                                                @endif
                                            @endcompany
                                        </a>
                                        @candidate
                                        <ul class="custom-border dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                            <li>
                                                <a class="dropdown-item {{ request()->routeIs('candidate.dashboard') ? 'active' : '' }}"
                                                    href="{{ route('candidate.dashboard') }}">
                                                    <i class="ph-stack"></i>
                                                    {{ __('dashboard') }}
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item {{ request()->routeIs('candidate.setting') ? 'active' : '' }}"
                                                    href="{{ route('candidate.setting') }}">
                                                    <i class="ph-gear"></i>
                                                    {{ __('settings') }}
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('logout') }}"
                                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                    <i class="ph-sign-out"></i>
                                                    {{ __('log_out') }}
                                                </a>
                                                <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                                    class="d-none">
                                                    @csrf
                                                </form>
                                            </li>
                                        </ul>
                                    @else
                                        <ul class="dropdown-menu custom-border" aria-labelledby="dropdownMenuButton1">
                                            <li>
                                                <a class="dropdown-item {{ request()->routeIs('company.dashboard') ? 'active' : '' }}"
                                                    href="{{ route('company.dashboard') }}">
                                                    <i class="ph-stack"></i>
                                                    {{ __('dashboard') }}
                                                </a>
                                            </li>
                                            <!-- <li>
                                                <a class="dropdown-item {{ request()->routeIs('company.myjob') ? 'active' : '' }}"
                                                    href="{{ route('company.myjob') }}">
                                                    <i class="ph-suitcase-simple"></i>
                                                    {{ __('my_jobs') }}
                                                </a>
                                            </li> -->
                                            <li>
                                                <a class="dropdown-item {{ request()->routeIs('company.setting') ? 'active' : '' }}"
                                                    href="{{ route('company.setting') }}">
                                                    <i class="ph-gear"></i>
                                                    {{ __('settings') }}
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('logout') }}"
                                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                    <i class="ph-sign-out"></i>
                                                    {{ __('log_out') }}
                                                </a>
                                                <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                                    class="d-none">
                                                    @csrf
                                                </form>
                                            </li>
                                        </ul>
                                        @endcandidate
                                    </div>
                                    @if (!request()->is('email/verify'))
                                        @company
                                            <li class="tw-hidden sm:tw-block">

                                                <a href="{{ route('company.job.create') }}">
                                                    <button class="btn btn-primary">
                                                        {{ __('post_job') }}
                                                    </button>
                                                </a>
                                            </li>
                                        @endcompany
                                    @endif
                                    @if (request()->is('email/verify'))
                                        <li>
                                            <a href="{{ route('logout') }}"
                                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                <button class="btn btn-primary">
                                                    {{ __('log_out') }}
                                                </button>
                                            </a>
                                        </li>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                            class="d-none">
                                            @csrf
                                        </form>
                                    @endif
                                </ul>
                            @endauth
                            @guest
                                <ul class="list-unstyled tw-flex tw-gap-3 tw-items-center tw-justify-between">
                                    <li>
                                        <a href="{{ route('login') }}"
                                            class="btn btn-outline-primary">{{ __('sign_in') }}</a>
                                    </li>
                                    <li class="d-none d-sm-block">
                                        <a href="{{ route('register') }}"
                                            class="btn btn-primary">{{ __('register') }}
                                        </a>
                                    </li>
                                </ul>
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="rt-mobile-menu-overlay"></div>
        <div class="sidebar-overlay"></div>
    </div>
</header>
