import './bootstrap';
import Vue from 'vue/dist/vue.js';
import '../app.css';

// Import components
import ChatBox from './components/Company/ChatBox.vue';

// Register components
Vue.component("chat-box", ChatBox);

// Initialize Vue instances after DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize chat box if element exists
    const companyChatBox = document.getElementById('companyChatBox');
    if (companyChatBox) {
        new Vue({
            el: '#companyChatBox',
            data() {
                return {
                    // Add any chat-specific data here
                }
            },
            methods: {
                // Add any chat-specific methods here
            }
        });
    }

    // Initialize main app if element exists
    const appElement = document.getElementById('app');
    if (appElement) {
        new Vue({
            el: '#app',
            data() {
                return {
                    // Add any app-specific data here
                }
            },
            methods: {
                // Add any app-specific methods here
            }
        });
    }
});