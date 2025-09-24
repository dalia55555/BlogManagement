
<!-- Pusher and Laravel Echo for SOS alerts -->
<script src="https://js.pusher.com/7.2/pusher.min.js"></script>
<script>
    // Define a simple Echo class for Pusher
    class Echo {
        constructor(options) {
            this.options = options;
            this.connector = null;
            this.channels = {};

            if (this.options.broadcaster === 'pusher') {
                // Configure Pusher
                this.connector = new Pusher(this.options.key, {
                    cluster: this.options.cluster,
                    encrypted: this.options.encrypted || true,
                    authEndpoint: this.options.authEndpoint,
                    auth: this.options.auth
                });
            }
        }

        // Listen for an event on a channel
        channel(channel) {
            if (!this.channels[channel]) {
                this.channels[channel] = this.connector.subscribe(channel);
            }
            return this.channels[channel];
        }

        // Listen for an event on a private channel
        private(channel) {
            return this.channel('private-' + channel);
        }

        // Listen for an event on a presence channel
        join(channel) {
            return this.channel('presence-' + channel);
        }

        // Listen for an event on a channel
        listen(channel, event, callback) {
            this.channel(channel).bind(event, callback);
            return this;
        }
    }

    // Initialize Echo with Pusher for SOS alerts
    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: '{{ env("PUSHER_APP_KEY") }}',
        cluster: '{{ env("PUSHER_APP_CLUSTER", "mt1") }}',
        encrypted: true,
        authEndpoint: '{{ route("broadcasting.auth") }}',
        auth: {
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            }
        },
        // Enable client debugging
        enabledTransports: ['ws', 'wss'],
        disableStats: false
    });

    // Log when Echo is ready
    console.log('Echo initialized for SOS alerts');

</script>
@include('dashboard.layout.sos-translations')

<script src="{{ asset('_dashboard/js/sos-alerts.js') }}"></script>
