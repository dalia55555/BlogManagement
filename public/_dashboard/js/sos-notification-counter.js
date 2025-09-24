/**
 * SOS Notification Counter
 *
 * This script handles the notification counter for SOS orders
 * in the sidebar. It fetches the count of unread SOS alerts from the server
 * and displays it in the sidebar. The counter is reset when the SOS orders
 * tab is clicked.
 */

// Initialize counter when document is ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('Initializing SOS notification counter system...');

    // Initialize the counter
    initSosNotificationCounter();

    // Fetch unread count immediately
    setTimeout(function() {
        fetchUnreadCount();
        console.log('Initial fetch of unread count completed');
    }, 1000);

    // Set up periodic refresh (every 15 seconds)
    setInterval(fetchUnreadCount, 15000);

    // Log initialization complete
    console.log('SOS notification counter system initialized');
});

/**
 * Initialize the SOS notification counter
 */
function initSosNotificationCounter() {
    console.log('Initializing SOS notification counter...');

    // Get counter element
    const counterElement = document.getElementById('sos-notification-counter');
    const sosOrdersLink = document.getElementById('sos-orders-link');

    if (!counterElement || !sosOrdersLink) {
        console.error('SOS notification counter elements not found');
        return;
    }

    console.log('SOS notification counter elements found');

    // Initialize counter from localStorage if available
    let counter = parseInt(localStorage.getItem('sosNotificationCount') || '0');
    updateCounterDisplay(counter);

    // Reset counter when clicking on the SOS orders link
    sosOrdersLink.addEventListener('click', function() {
        resetCounter();
    });

    // Check if we're on the SOS orders page and reset counter if we are
    if (window.location.pathname.includes('/dashboard/sos-orders')) {
        resetCounter();
    }
}

/**
 * Set the notification counter to a specific value
 *
 * @param {number} count The count to set
 */
function setCounter(count) {
    localStorage.setItem('sosNotificationCount', count.toString());
    updateCounterDisplay(count);
}

/**
 * Increment the notification counter
 */
function incrementCounter() {
    let counter = parseInt(localStorage.getItem('sosNotificationCount') || '0');
    counter++;
    localStorage.setItem('sosNotificationCount', counter.toString());
    updateCounterDisplay(counter);
}

/**
 * Update the counter display
 *
 * @param {number} count The count to display
 */
function updateCounterDisplay(count) {
    const counterElement = document.getElementById('sos-notification-counter');
    if (!counterElement) {
        console.error('Counter element not found in updateCounterDisplay');
        return;
    }


    if (count > 0) {
        counterElement.textContent = count;
        counterElement.style.display = 'flex';

        // Make sure it's visible by adding !important
        setTimeout(function() {
            if (counterElement.style.display !== 'flex') {
                counterElement.setAttribute('style', 'display: flex !important');
            }
        }, 100);
    } else {
        counterElement.style.display = 'none';
    }
}

/**
 * Reset the notification counter
 */
function resetCounter() {
    localStorage.setItem('sosNotificationCount', '0');
    updateCounterDisplay(0);

    // Mark all alerts as read on the server
    fetch('/dashboard/sos-orders/alerts/mark-all-read', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
    })
    .catch(error => {
        console.error('Error marking SOS alerts as read:', error);
    });
}

/**
 * Fetch the count of unread SOS alerts from the server
 */
function fetchUnreadCount() {

    // Add a timestamp to prevent caching
    const timestamp = new Date().getTime();
    const url = `/dashboard/sos-orders/alerts/unread-count?_=${timestamp}`;

    fetch(url, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        cache: 'no-store'
    })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {

            // Update the counter with the new count
            setCounter(data.count);

            // Force the counter to be visible if count > 0
            if (data.count > 0) {
                const counterElement = document.getElementById('sos-notification-counter');
                if (counterElement) {
                    counterElement.style.display = 'flex';
                    counterElement.textContent = data.count;
                }
            }
        })
        .catch(error => {
            console.error('Error fetching unread SOS alerts count:', error);
        });
}

// Make fetchUnreadCount globally available
window.fetchUnreadCount = fetchUnreadCount;

/**
 * Test functions to manually control the notification counter
 * These can be called from the browser console for testing
 * @type {Object}
 */
// @ts-ignore
window.sosCounter = {
    // Increment the counter by 1
    increment: function() {
        incrementCounter();
        return 'SOS notification counter incremented';
    },

    // Set the counter to a specific value
    set: function(count) {
        setCounter(count);
        return 'SOS notification counter set to ' + count;
    },

    // Reset the counter to 0
    reset: function() {
        resetCounter();
        return 'SOS notification counter reset to 0';
    },

    // Get the current counter value
    get: function() {
        const count = parseInt(localStorage.getItem('sosNotificationCount') || '0');
        return count;
    }
};
