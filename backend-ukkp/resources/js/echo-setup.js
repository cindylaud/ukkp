/**
 * Laravel Echo Setup for Real-time Summary Broadcasting
 * Place this in resources/js/bootstrap.js or resources/js/echo-setup.js
 */

import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// Option 1: Using Pusher (Recommended for production)
window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: true,
});

// Option 2: Using Ably (Alternative)
// import * as Ably from 'ably';
// window.Echo = new Echo({
//     broadcaster: 'ably',
//     key: import.meta.env.VITE_ABLY_KEY,
// });

// Option 3: Using Log driver (Development)
// window.Echo = new Echo({
//     broadcaster: 'log',
// });

/**
 * Example: Listen for summary completion event
 * 
 * Usage in Alpine.js component:
 * 
 * window.Echo.private(`khotbah.${khotbahId}`)
 *     .listen('summary.finished', (data) => {
 *         console.log('Summary completed:', data);
 *         // Update UI with summary data
 *     });
 */

/**
 * Example: Custom Event Listener Setup
 * 
 * You can also setup listeners manually in your components:
 */

// Listen for all summary events (for debugging)
if (window.Echo) {
    // This won't work with private channels, use inside component instead
    console.log('Laravel Echo initialized');
    console.log('Broadcaster:', import.meta.env.VITE_BROADCAST_DRIVER || 'log');
}

/**
 * Example: Broadcasting Event Handler
 * 
 * When SummarizeKhotbahJob completes, it broadcasts:
 * KhotbahSummaryFinished {
 *     'khotbah_id': 123,
 *     'summary': 'Ringkasan teks...',
 *     'main_message': 'Pesan utama...',
 *     'error': null or 'Error message',
 *     'completed_at': '2024-12-08T10:30:45Z'
 * }
 */

export default {
    /**
     * Setup listener untuk khotbah tertentu
     * @param {number} khotbahId - ID of khotbah
     * @param {function} onSummaryFinished - Callback function
     * @param {function} onError - Error callback
     */
    listenForSummary: function(khotbahId, onSummaryFinished, onError) {
        if (!window.Echo) {
            console.error('Laravel Echo not initialized');
            return;
        }

        window.Echo.private(`khotbah.${khotbahId}`)
            .listen('summary.finished', (data) => {
                console.log('Received summary event:', data);
                
                if (data.error) {
                    if (onError) onError(data.error);
                } else {
                    if (onSummaryFinished) onSummaryFinished(data);
                }
            })
            .error((error) => {
                console.error('Echo subscription error:', error);
                if (onError) onError('Connection error');
            });
    },

    /**
     * Stop listening untuk specific khotbah
     * @param {number} khotbahId - ID of khotbah
     */
    stopListeningForSummary: function(khotbahId) {
        if (!window.Echo) return;
        
        window.Echo.leaveChannel(`private-khotbah.${khotbahId}`);
    },
};
