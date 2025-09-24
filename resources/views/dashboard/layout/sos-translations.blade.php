<script>
    // Create a global object to store translations
    window.sosTranslations = {
        emergency_sos_alert: '{{ __("sos.emergency_sos_alert") }}',
        sos_alert_for_order: '{{ __("sos.sos_alert_for_order", ["order_id" => ":order_id"]) }}',
        emergency_triggered: '{{ __("sos.emergency_triggered") }}',
        immediate_attention: '{{ __("sos.immediate_attention") }}',
        view_order_details: '{{ __("sos.view_order_details") }}',
        close_alert: '{{ __("sos.close_alert") }}',
    };
</script>
