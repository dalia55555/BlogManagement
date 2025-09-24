<?php

namespace App\DataTables;

use App\Models\Admin;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class AdminDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param  QueryBuilder  $query  Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', 'dashboard.admins.action')
            ->addColumn('status', function ($admin) {
                return view('dashboard.admins.status', ['admin' => $admin]);
            })
            ->addColumn('email', function ($admin) {
                return '<span class="text-lowercase">'.($admin->email).'</span>';
            })
            ->addIndexColumn()
            ->filterColumn('is_active', function ($query, $keyword) {
                if ($keyword !== '') {
                    $query->where('is_active', $keyword);
                }
            })
            ->setRowId('id')
            ->rawColumns(['action', 'status', 'email']);
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Admin $model): QueryBuilder
    {
        return $model->newQuery()
            ->when(request()->has('is_active') && request()->is_active != '', function ($q) {
                $q->where('is_active', request()->is_active);
            })
            ->when(request()->fromDate, function ($q) {
                $q->whereDate('created_at', '>=', request()->fromDate);
            })
            ->when(request()->toDate, function ($q) {
                $q->whereDate('created_at', '<=', request()->toDate);
            });
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('admin-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(6, 'desc')
            ->responsive(true)
            ->selectStyleSingle()
            ->responsive()
            ->buttons([])
            ->language([
                'lengthMenu' => '_MENU_',
                'sProcessing' => __('Loading...'),
                'sLengthMenu' => '',
                'sZeroRecords' => __('There is no data'),
                'sEmptyTable' => __('There is no data'),
                'infoFiltered' => '',
                'sInfo' => '',
                'sInfoEmpty' => '',
                'sInfoPostFix' => '',
                'sSearch' => '',
                'sSearchPlaceholder' => __('Search'),
                'sUrl' => '',
                'sInfoThousands' => ',',
                'sLoadingRecords' => __('Loading...'),
                'oPaginate' => [
                    'sNext' => "<i class='next'></i>",
                    'sPrevious' => "<i class='previous'></i>",
                ],
            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#'),
            Column::make('name')->title(__('name')),
            Column::make('phone')->title(__('phone')),
            Column::make('email')->title(__('email')),
            Column::computed('status')->title(__('status')),
            Column::computed('action')->title(__('actions')),
            Column::make('created_at')->title(__('Created At'))->orderable(true)->hidden(), // Ensure sorting is enabled

        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Admin_'.date('YmdHis');
    }
}
