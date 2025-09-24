@push('scripts')

<script src="{{asset('_dashboard/app-assets/vendors/js/ui/jquery.sticky.js')  }}"></script>
<script src="{{asset('datatables/datatables.min.js')  }}"></script>
<script>
    $('.dataex-html5-selectors').DataTable({
        dom: 'Bfrtip',
        ordering: true,
        order: [], // Force DataTables to control sorting dynamically
        columnDefs: [
            { targets: '_all', orderable: true }
        ],
            responsive:true,
            buttons: [
              {
                    extend: 'copyHtml5',
                    exportOptions: {
                        columns: [0, ':visible']
                    }
                },
                {
                    extend: 'pdfHtml5',
                    exportOptions: {
                        columns: ':visible'
                       }
                   },
                   {
                       text: 'JSON',
                       action: function ( e, dt, button, config ) {
                           var data = dt.buttons.exportData();

                           $.fn.dataTable.fileSave(
                               new Blob( [ JSON.stringify( data ) ] ),
                               'Export.json'
                           );
                       }
                   },
                {
                    extend: 'print',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'excel',
                    exportOptions: {
                        columns: ':visible'
                    }
                }
            ]
        });
    </script>

<script>
    // Initialize all DataTables with filters
    function initDataTablesWithFilters() {
        $('[data-datatable-filter]').each(function() {
            const tableId = $(this).data('datatable-filter');
            const filterConfig = $(this).data('filter-config') || {};

            if (typeof window.LaravelDataTables !== 'undefined' &&
                window.LaravelDataTables[tableId] !== undefined) {

                const dataTable = window.LaravelDataTables[tableId];

                // Apply all filters from configuration
                dataTable.on('preXhr.dt', function(e, settings, data) {
                    Object.keys(filterConfig).forEach(filterName => {
                        const filterElement = $(filterConfig[filterName]);
                        if (filterElement.length) {
                            data[filterName] = filterElement.val();
                        }
                    });
                });

                $('#resetFilters').on('click', function() {
                    $('#filtersForm')[0].reset();
                    dataTable.ajax.reload();
                });

                // Set up filter change events
                Object.keys(filterConfig).forEach(filterName => {
                    $(filterConfig[filterName]).on('change', function() {
                        dataTable.ajax.reload();
                    });

                    // Initialize with any existing values from URL
                    const urlParams = new URLSearchParams(window.location.search);
                    if (urlParams.has(filterName)) {
                        $(filterConfig[filterName]).val(urlParams.get(filterName));
                        dataTable.ajax.reload();
                    }
                });
            }
        });
    }

    // Initialize when document is ready and on every DataTable draw
    $(document).ready(function() {
        initDataTablesWithFilters();
    });

    // Reinitialize when new DataTables are loaded (e.g., after AJAX calls)
    $(document).on('init.dt', function() {
        initDataTablesWithFilters();
    });
</script>
@endpush
@push('styles')
<link rel="stylesheet" href="{{ asset('_dashboard/app-assets/vendors/css/vendors-rtl.min.css') }}">
<link rel="stylesheet" href="{{ asset('datatables/datatables.min.css') }}">
@endpush
