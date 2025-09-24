/**
 * SOS Alerts Handler for Admin Dashboard
 *
 * This script listens for SOS alerts from users and drivers
 * and displays them as popup notifications in the admin dashboard.
 */

// Initialize when document is ready
document.addEventListener('DOMContentLoaded', function() {
    initSosAlertsListener();
});

/**
 * Initialize the SOS alerts listener
 */
function initSosAlertsListener() {
    // Check if Echo is available (Laravel Echo should be initialized in the main layout)
    if (typeof window.Echo !== 'undefined') {
        try {
            // Get the channel
            const channel = window.Echo.channel('admin-sos-alerts');

            // Bind to the OrderSosAlert event
            channel.bind('OrderSosAlert', function(data) {
                console.log('SOS Alert received:', data);

                // Show the alert popup
                showSosAlert(data);

                // Update the notification counter
                if (typeof window.fetchUnreadCount === 'function') {
                    console.log('Updating notification counter...');
                    window.fetchUnreadCount();

                    // Force an immediate increment as a fallback
                    if (typeof window.sosCounter !== 'undefined' && typeof window.sosCounter.increment === 'function') {
                        window.sosCounter.increment();
                    }
                } else {
                    console.error('fetchUnreadCount function not available');
                }

            });

        } catch (error) {
            console.error('Error initializing SOS alerts listener:', error);
        }
    } else {
        console.error('Laravel Echo is not available. SOS alerts will not work.');
    }
}

/**
 * Show an SOS alert popup using SweetAlert
 *
 * @param {Object} data The SOS alert data
 */
function showSosAlert(data) {
    try {
        // Log the data structure for debugging

        // Make sure we have order data
        if (!data || !data.order) {
            console.error('Invalid SOS alert data:', data);
            return;
        }

        // Format the order info
        const order = data.order;
        const orderId = order.id || 'Unknown';

        // Try multiple methods to detect Arabic
        let isArabic = false;

        // Method 1: Check HTML lang attribute
        if (document.documentElement.lang === 'ar') {
            isArabic = true;
        }

        // Method 2: Check for RTL direction on body or html
        if (document.body.dir === 'rtl' || document.documentElement.dir === 'rtl') {
            isArabic = true;
        }

        // Method 3: Check for specific classes that might indicate Arabic
        if (document.body.classList.contains('rtl') || document.body.classList.contains('arabic')) {
            isArabic = true;
        }

        // Method 4: Check URL for language indicator
        if (window.location.href.includes('/ar/') || window.location.href.includes('lang=ar')) {
            isArabic = true;
        }

        // Get translations
        let translations = {
            title: isArabic ? '⚠️ تنبيه طوارئ' : '⚠️ EMERGENCY SOS ALERT',
            orderAlert: isArabic ? `تنبيه طوارئ للطلب رقم ${orderId}#` : `SOS Alert for Order #${orderId}`,
            message1: isArabic ? 'تم إطلاق تنبيه طوارئ لهذا الطلب.' : 'An emergency SOS alert has been triggered for this order.',
            message2: isArabic ? 'قد يتطلب الأمر اهتمامًا فوريًا.' : 'Immediate attention may be required.',
            viewButton: isArabic ? 'عرض تفاصيل الطلب' : 'View Order Details',
            closeButton: isArabic ? 'إغلاق التنبيه' : 'Close Alert'
        };

        // Try to get translations from the global object if it exists
        try {
            if (typeof window['sosTranslations'] !== 'undefined') {
                const sosTranslations = window['sosTranslations'];

                // Replace :order_id placeholder with actual order ID
                const orderAlertText = sosTranslations['sos_alert_for_order'].replace(':order_id', orderId);

                translations = {
                    title: '⚠️ ' + sosTranslations['emergency_sos_alert'],
                    orderAlert: orderAlertText,
                    message1: sosTranslations['emergency_triggered'],
                    message2: sosTranslations['immediate_attention'],
                    viewButton: sosTranslations['view_order_details'],
                    closeButton: sosTranslations['close_alert']
                };
            }
        } catch (error) {
            console.error('Error loading translations:', error);
            // Fallback to the default translations defined above
        }

        // Set text direction based on locale
        const direction = isArabic ? 'rtl' : 'ltr';

        // Show SweetAlert in the center of the page
        Swal.fire({
            title: translations.title,
            html: `
                <div class="mb-3" style="font-size: 18px; color: #d33; direction: ${direction}; text-align: center;">
                    <strong>${translations.orderAlert}</strong>
                </div>
                <div class="mt-2" style="font-size: 14px; direction: ${direction}; text-align: center;">
                    <p>${translations.message1}</p>
                    <p>${translations.message2}</p>
                </div>
            `,
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: translations.viewButton,
            cancelButtonText: translations.closeButton,
            customClass: {
                popup: 'custom-swal',
                title: 'text-center',
                htmlContainer: 'text-center',
                actions: 'justify-content-center',
                confirmButton: 'swal-button',
                cancelButton: 'swal-button'
            },
            buttonsStyling: false,
            // Make the alert more prominent
            width: '500px',
            padding: '20px',
            // Don't allow clicking outside to dismiss
            allowOutsideClick: false,
            // Add a timer to auto-close after 30 seconds if no action is taken
            timer: 30000,
            timerProgressBar: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Navigate to the order details page
                window.location.href = `/dashboard/sos-orders/${orderId}`;
            }
        });

        // Play alert sound if needed
        // You can add sound functionality here if required

    } catch (error) {
        console.error('Error showing SOS alert:', error);
    }
}
