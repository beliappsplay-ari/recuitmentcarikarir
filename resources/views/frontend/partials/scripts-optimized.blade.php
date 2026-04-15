{{-- Optimized JavaScript Loading Strategy --}}

{{-- Critical scripts - load immediately --}}
<script src="{{ asset('frontend/assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('frontend/assets/js/bootstrap.bundle.js') }}"></script>

{{-- Non-critical scripts - load asynchronously --}}
<script>
// Async script loader function
function loadScript(src, callback) {
    const script = document.createElement('script');
    script.src = src;
    script.async = true;
    if (callback) script.onload = callback;
    document.head.appendChild(script);
}

// Load non-critical scripts after page load
window.addEventListener('load', function() {
    // UI Enhancement scripts (can be delayed)
    loadScript('{{ asset("frontend/assets/js/aos.js") }}');
    loadScript('{{ asset("frontend/assets/js/slick.min.js") }}');
    loadScript('{{ asset("backend/plugins/toastr/toastr.min.js") }}');
    loadScript('{{ asset("backend/plugins/sweetalert2/sweetalert2.all.min.js") }}');
    
    // Feature-specific scripts (load on demand)
    if (document.querySelector('.select2')) {
        loadScript('{{ asset("backend/plugins/select2/js/select2.min.js") }}');
    }
    
    if (document.querySelector('.datepicker')) {
        loadScript('{{ asset("frontend/assets/js/bootstrap-datepicker.min.js") }}');
    }
    
    if (document.querySelector('.sortable')) {
        loadScript('{{ asset("frontend/assets/js/sortable.min.js") }}');
    }
    
    // Heavy scripts - only load when needed
    if (document.querySelector('.ckeditor') || document.querySelector('[data-editor]')) {
        loadScript('{{ asset("frontend/assets/js/ckeditor.min.js") }}');
    }
    
    // Scroll effects - only if needed
    if (document.querySelector('[data-aos]')) {
        loadScript('{{ asset("frontend/assets/js/waypoints.min.js") }}');
        loadScript('{{ asset("frontend/assets/js/jquery.counterup.min.js") }}');
        loadScript('{{ asset("frontend/assets/js/scrollax.min.js") }}');
    }
});

// Intersection Observer for lazy loading scroll effects
const observerOptions = {
    threshold: 0.1,
    rootMargin: '50px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            // Load scroll-related scripts only when scrolling elements are visible
            if (!window.scrollEffectsLoaded) {
                loadScript('{{ asset("frontend/assets/js/jquery.scrollUp.min.js") }}');
                // Remove OverlayScrollbars.js (360KB) - use native scrollbars
                window.scrollEffectsLoaded = true;
            }
        }
    });
}, observerOptions);

// Observe scroll-dependent elements
document.addEventListener('DOMContentLoaded', function() {
    const scrollElements = document.querySelectorAll('[data-scroll], .scroll-to-top, .animated-on-scroll');
    scrollElements.forEach(el => observer.observe(el));
});
</script>

{{-- Essential app scripts --}}
<script src="{{ asset('frontend') }}/assets/js/axios.min.js"></script>
<script src="{{ asset('frontend/assets/js/app.js') }}"></script>
@vite('resources/frontend/js/app.js')

{{-- reCAPTCHA - only load when actually needed --}}
@if(config('captcha.active'))
<script src='https://www.google.com/recaptcha/api.js'></script>
@endif

<script>
    var auth_check = $('#auth_user').val();

    if (auth_check == 1) {
        // Debounce the unread count check to reduce server load
        let unreadCountTimer;
        
        function loadUnreadMessageCount(){
            clearTimeout(unreadCountTimer);
            unreadCountTimer = setTimeout(() => {
                $.ajax({
                    url: "{{ route('load.unread.count') }}",
                    type: "GET",
                    dataType: "json",
                    timeout: 5000, // 5 second timeout
                    success: function (response) {
                        const count = response.count || 0;
                        if (count > 0) {
                            $('.unread-message-part').removeClass('d-none');
                        } else {
                            $('.unread-message-part').addClass('d-none');
                        }
                    },
                    error: function(xhr, status, error) {
                        // Fail silently for unread count to not break page functionality
                        console.log('Unread count failed to load');
                    }
                });
            }, 100); // Debounce by 100ms
        }

        // Load unread count initially
        loadUnreadMessageCount();

        // Optional: Refresh every 30 seconds instead of every page load
        setInterval(loadUnreadMessageCount, 30000);

        function playAudio(){
            const audio = new Audio("/frontend/assets/sound.mp3");
            audio.play().catch(e => console.log('Audio play failed:', e));
        }
    }

    // autocomplete
    var path = "{{ route('website.job.autocomplete') }}";

    $('.global_header_search').keyup(function(e) {
        var keyword = $(this).val();

        if (keyword != '') {
            $.ajax({
                url: path,
                type: "GET",
                dataType: "json",
                data: {
                    search: keyword
                },
                success: function(data) {
                    $('#autocomplete_job_results').fadeIn();
                    $('#autocomplete_job_results').html(data);
                }
            });
        } else {
            $('#autocomplete_job_results').fadeOut();
        }
    });

    $(document).on('click', function(e) {
        if (!$(e.target).closest('.nav-search-box').length) {
            $('#autocomplete_job_results').fadeOut();
        }
    });

    $('.select_job').click(function() {
        var job_title = $(this).data('job_title');
        $('.global_header_search').val(job_title);
        $('#autocomplete_job_results').fadeOut();
    });

    $(document).on('click', function(e) {
        if (!$(e.target).closest('.nav-search-box').length) {
            $('#autocomplete_job_results').fadeOut();
        }
    });

    // Newsletter subscription
    function subscribeNewsletter() {
        let email = $('#newsletter_email').val();

        if (email == '') {
            toastr.error('Email Required', 'Error!', {
                timeOut: 5000
            });
            return false;
        }

        $.ajax({
            url: "{{ route('newsletter.subscribe') }}",
            type: "POST",
            data: {
                email: email,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(data) {
                if (data.success) {
                    toastr.success(data.message, 'Success !', {
                        timeOut: 5000
                    });
                    $('#newsletter_email').val('');
                } else {
                    toastr.error(data.message, 'Error !', {
                        timeOut: 5000
                    });
                }
            }
        });
    }

    // Job bookmark functionality
    function toggleBookmarkJob(el) {
        var isAuthenticated = el.getAttribute('data-is_authentication');
        var jobId = el.getAttribute('data-job_id');

        if (isAuthenticated) {
            // Handle bookmark toggle
            let button = $(el);
            let bookmarked = button.hasClass('bookmark');

            $.ajax({
                url: "{{ route('website.job.bookmark') }}",
                type: "POST",
                data: {
                    'job_id': jobId,
                    '_token': "{{ csrf_token() }}",
                },
                dataType: 'json',
                success: function(data) {
                    if (data.success) {
                        if (bookmarked) {
                            button.removeClass('bookmark');
                            button.addClass('bookmarked');
                            toastr.success(data.message, 'Success!');
                        } else {
                            button.removeClass('bookmarked');
                            button.addClass('bookmark');
                            toastr.success(data.message, 'Success!');
                        }
                    } else {
                        toastr.error(data.message, 'Error!');
                    }
                }
            });
        } else {
            $('#loginModal').modal('show');
        }
    }

    // Language switcher
    function setLanguage(language_code) {
        $.ajax({
            url: "{{ route('changeLanguage') }}",
            type: "GET",
            data: {
                'language_code': language_code
            },
            success: function(data) {
                location.reload();
            }
        });
    }

    // Company follow/unfollow
    function followCompany(element) {
        var isAuthenticated = element.getAttribute('data-is_authentication');

        if (isAuthenticated) {
            let button = $(element);
            let followed = button.hasClass('followed');
            let companyId = button.data('id');

            if (followed) {
                button.removeClass('followed').addClass('follow').text('Follow');
            } else {
                button.removeClass('follow').addClass('followed').text('Following');
            }

            $.ajax({
                url: "{{ route('website.company.follow') }}",
                type: "POST",
                data: {
                    'company_id': companyId,
                    '_token': "{{ csrf_token() }}",
                },
                success: function(data) {
                    toastr.success(data.message, 'Success!');
                }
            });
        } else {
            $('#loginModal').modal('show');
        }
    }

    // Country/state dependency
    $('#country').on('change', function() {
        var country = $(this).val();
        
        if (country) {
            $.get("{{ url('/') }}/get-states/" + country, function(data) {
                $('#state').empty();
                $('#state').append('<option value="">{{ __("select_state") }}</option>');
                $.each(data, function(index, state) {
                    $('#state').append('<option value="' + state.id + '">' + state.name + '</option>');
                });
            });
        } else {
            $('#state').empty();
            $('#state').append('<option value="">{{ __("select_state") }}</option>');
        }
    });

    $('#state').on('change', function() {
        var state = $(this).val();
        
        if (state) {
            $.get("{{ url('/') }}/get-cities/" + state, function(data) {
                $('#city').empty();
                $('#city').append('<option value="">{{ __("select_city") }}</option>');
                $.each(data, function(index, city) {
                    $('#city').append('<option value="' + city.id + '">' + city.name + '</option>');
                });
            });
        } else {
            $('#city').empty();
            $('#city').append('<option value="">{{ __("select_city") }}</option>');
        }
    });

    // Search functionality
    function searchJobsCategory() {
        var category = $('#search_category').val();
        var location = $('#search_location').val() || '';
        
        var url = "{{ route('website.job') }}" + '?category=' + category + '&location=' + location;
        window.location.href = url;
    }

    function JobsSearchByKeyword() {
        var keyword = $('.global_header_search').val();
        var location = $('#header_search_location').val() || '';
        
        var url = "{{ route('website.job') }}" + '?keyword=' + keyword + '&location=' + location;
        window.location.href = url;
    }

    // Initialize page-specific functionality after DOM is ready
    $(document).ready(function() {
        // Only initialize features that are actually present on the page
        if ($('.select2').length) {
            // Load and initialize select2 only if elements exist
            loadScript('{{ asset("backend/plugins/select2/js/select2.min.js") }}', function() {
                $('.select2').select2();
            });
        }
        
        if ($('[data-aos]').length) {
            // Load AOS only if elements with data-aos exist
            loadScript('{{ asset("frontend/assets/js/aos.js") }}', function() {
                AOS.init();
            });
        }
        
        if ($('.slick-slider').length) {
            // Load Slick only if sliders exist
            loadScript('{{ asset("frontend/assets/js/slick.min.js") }}', function() {
                $('.slick-slider').slick();
            });
        }
    });
</script>

{{-- Page-specific scripts stack --}}
@stack('script')
@yield('script')

{{-- Conditional heavy scripts --}}
@stack('heavy_scripts')
@yield('heavy_scripts')
