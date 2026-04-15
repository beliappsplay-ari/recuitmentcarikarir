// Optimized message count loader
class MessageCountLoader {
    constructor() {
        this.isLoading = false;
        this.lastUpdate = 0;
        this.updateInterval = 30000; // 30 seconds
        this.maxRetries = 3;
        this.retryCount = 0;
        this.debounceTimer = null;
    }

    async loadUnreadCount() {
        // Prevent multiple simultaneous requests
        if (this.isLoading) {
            return;
        }

        // Debounce requests
        if (this.debounceTimer) {
            clearTimeout(this.debounceTimer);
        }

        this.debounceTimer = setTimeout(() => {
            this.performRequest();
        }, 100);
    }

    async performRequest() {
        const now = Date.now();
        
        // Rate limiting - don't update more than once every 5 seconds
        if (now - this.lastUpdate < 5000) {
            return;
        }

        this.isLoading = true;
        this.lastUpdate = now;

        try {
            const response = await fetch(window.routes.loadUnreadCount, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: AbortSignal.timeout(5000) // 5 second timeout
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            this.updateUI(data.count || 0);
            this.retryCount = 0; // Reset retry count on success
            
        } catch (error) {
            console.log('Unread count load failed:', error.message);
            this.handleError(error);
        } finally {
            this.isLoading = false;
        }
    }

    updateUI(count) {
        const unreadElements = document.querySelectorAll('.unread-message-part');
        
        unreadElements.forEach(element => {
            if (count > 0) {
                element.classList.remove('d-none');
                // Update count display if element exists
                const countDisplay = element.querySelector('.unread-count');
                if (countDisplay) {
                    countDisplay.textContent = count;
                }
            } else {
                element.classList.add('d-none');
            }
        });
    }

    handleError(error) {
        this.retryCount++;
        
        // Exponential backoff for retries
        if (this.retryCount <= this.maxRetries) {
            const delay = Math.pow(2, this.retryCount) * 1000; // 2s, 4s, 8s
            setTimeout(() => {
                this.performRequest();
            }, delay);
        }
    }

    startPolling() {
        // Initial load
        this.loadUnreadCount();
        
        // Set up interval polling
        setInterval(() => {
            this.loadUnreadCount();
        }, this.updateInterval);
    }

    // Call this when a message is sent/read to immediately refresh
    refresh() {
        this.lastUpdate = 0; // Reset rate limit
        this.loadUnreadCount();
    }
}

// Initialize only for authenticated users
if (window.authCheck === 1) {
    // Set up routes for the module
    window.routes = window.routes || {};
    window.routes.loadUnreadCount = document.querySelector('meta[name="unread-count-route"]')?.content || '/load-unread-count';
    
    // Initialize message count loader
    window.messageCountLoader = new MessageCountLoader();
    
    // Start polling when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            window.messageCountLoader.startPolling();
        });
    } else {
        window.messageCountLoader.startPolling();
    }
}

// Export for use in other modules
export default MessageCountLoader;
