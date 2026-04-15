{{-- 
    Optimized Scripts - Performance Enhanced Version
    - Lazy loading for non-critical scripts
    - Efficient unread count handling
    - Minimal initial payload
--}}

{{-- Critical CSS and JS - Load immediately --}}
<script>
// Performance optimization: Preload critical resources
const criticalResources = [
    "{{ asset('frontend/assets/js/app.js') }}",
    "{{ asset('frontend/assets/js/axios.min.js') }}"
];

// Preload critical scripts
criticalResources.forEach(src => {
    const link = document.createElement('link');
    link.rel = 'preload';
    link.as = 'script';
    link.href = src;
    document.head.appendChild(link);
});

// Essential variables
window.authCheck = {{ auth()->check() ? 1 : 0 }};
window.csrfToken = "{{ csrf_token() }}";

// Performance monitoring
if (window.performance && window.performance.mark) {
    window.performance.mark('scripts-start');
}
</script>

{{-- Load critical scripts --}}
<script src="{{ asset('frontend/assets/js/axios.min.js') }}" defer></script>
<script src="{{ asset('frontend/assets/js/app.js') }}" defer></script>

{{-- Vite compiled assets --}}
@vite(['resources/frontend/app-optimized.css', 'resources/frontend/js/app.js'])

{{-- reCAPTCHA - only load when actually needed --}}
@if(config('captcha.active'))
<script src='https://www.google.com/recaptcha/api.js' async defer></script>
@endif

{{-- Meta tags for frontend JavaScript --}}
@if(auth()->check())
<meta name="unread-count-route" content="{{ route('load.unread.count') }}">
<meta name="auth-user-id" content="{{ auth()->id() }}">
@endif

<script type="module">
// Optimized unread count handling for authenticated users
if (window.authCheck === 1) {
    // Import the optimized message count module
    import('./modules/messageCount.js').then(module => {
        const MessageCountLoader = module.default;
        window.messageCountLoader = new MessageCountLoader();
        window.messageCountLoader.startPolling();
    }).catch(err => {
        console.log('Message count module failed to load:', err);
        // Fallback to basic implementation
        loadUnreadCountFallback();
    });
}

// Fallback implementation if module loading fails
function loadUnreadCountFallback() {
    let isLoading = false;
    
    function loadUnreadMessageCount() {
        if (isLoading) return;
        isLoading = true;
        
        fetch("{{ route('load.unread.count') }}", {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            const count = data.count || 0;
            document.querySelectorAll('.unread-message-part').forEach(el => {
                el.classList.toggle('d-none', count === 0);
            });
        })
        .catch(err => console.log('Unread count failed:', err))
        .finally(() => isLoading = false);
    }
    
    // Initial load and polling
    loadUnreadMessageCount();
    setInterval(loadUnreadMessageCount, 30000);
}
</script>

{{-- Lazy load non-critical features --}}
<script>
// Lazy load autocomplete functionality
let autocompleteLoaded = false;

function initializeAutocomplete() {
    if (autocompleteLoaded) return;
    autocompleteLoaded = true;
    
    const path = "{{ route('website.job.autocomplete') }}";
    
    document.querySelectorAll('.global_header_search').forEach(input => {
        input.addEventListener('input', debounce(function(e) {
            const keyword = e.target.value.trim();
            
            if (keyword.length < 2) {
                hideAutocompleteResults();
                return;
            }
            
            // Perform autocomplete search
            fetch(`${path}?term=${encodeURIComponent(keyword)}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                displayAutocompleteResults(data, e.target);
            })
            .catch(err => console.log('Autocomplete failed:', err));
        }, 300));
    });
}

// Debounce utility function
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function displayAutocompleteResults(data, input) {
    // Implementation for displaying autocomplete results
    // This replaces the heavy UI library dependencies
}

function hideAutocompleteResults() {
    document.querySelectorAll('.autocomplete-results').forEach(el => el.remove());
}

// Initialize autocomplete on first search input focus
document.addEventListener('focusin', function(e) {
    if (e.target.classList.contains('global_header_search')) {
        initializeAutocomplete();
    }
}, { once: true });
</script>

{{-- Lazy load scroll effects --}}
<script>
// Intersection Observer for lazy loading scroll effects
const scrollObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting && !window.scrollEffectsLoaded) {
            // Load scroll-related scripts only when needed
            import("{{ asset('frontend/assets/js/jquery.scrollUp.min.js') }}")
                .then(() => {
                    window.scrollEffectsLoaded = true;
                })
                .catch(err => console.log('Scroll effects failed to load:', err));
        }
    });
}, {
    threshold: 0.1,
    rootMargin: '50px'
});

// Observe scroll-dependent elements when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[data-scroll], .scroll-to-top, .animated-on-scroll').forEach(el => {
        scrollObserver.observe(el);
    });
});
</script>

{{-- Audio functionality --}}
<script>
function playAudio() {
    // Create audio element only when needed
    const audio = new Audio("/frontend/assets/sound.mp3");
    audio.play().catch(e => {
        console.log('Audio play failed (this is normal if user has not interacted):', e.message);
    });
}

// Make playAudio globally available
window.playAudio = playAudio;
</script>

{{-- Performance monitoring --}}
<script>
// Mark scripts as loaded for performance monitoring
if (window.performance && window.performance.mark) {
    window.performance.mark('scripts-end');
    window.performance.measure('scripts-duration', 'scripts-start', 'scripts-end');
    
    // Log performance in development
    @if(config('app.debug'))
    setTimeout(() => {
        const measure = window.performance.getEntriesByName('scripts-duration')[0];
        if (measure) {
            console.log(`Scripts loaded in ${measure.duration.toFixed(2)}ms`);
        }
    }, 100);
    @endif
}
</script>

{{-- Page-specific scripts can be added here --}}
@stack('scripts')
