@push('scripts')
<script>
    $(document).ready(function () {
        var drEvent = $('.dropify').dropify();

        // Set remove_image = 1 when image is removed
        drEvent.on('dropify.afterClear', function () {
            $('#remove_image').val('1');
        });

        // Reset remove_image = 0 if a new file is selected
        $('.dropify').on('change', function () {
            if ($(this).val()) {
                $('#remove_image').val('0');
            }
        });
    });
</script>


@endpush
