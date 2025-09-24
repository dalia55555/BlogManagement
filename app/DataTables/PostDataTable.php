<?php

namespace App\DataTables;

use App\Models\Post;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PostDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('user', function ($post) {
                return $post->user?->name ?? '-';
            })
            ->addColumn('status', function ($post) {
                return view('dashboard.posts.status', compact('post'));
            })
            ->addColumn('action', function ($post) {
                return view('dashboard.posts.action', compact('post'));
            })
            ->addIndexColumn()
            ->setRowId('id')
            ->rawColumns(['status', 'action']);
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Post $model): QueryBuilder
    {
        return $model->newQuery()
            ->with('user:id,name,email')
            ->when(request()->get('is_active') !== null && request()->get('is_active') !== '', function ($q) {
                $q->where('status', request()->get('is_active'));
            })
            ->when(request()->get('fromDate'), function ($q) {
                $q->whereDate('created_at', '>=', request()->get('fromDate'));
            })
            ->when(request()->get('toDate'), function ($q) {
                $q->whereDate('created_at', '<=', request()->get('toDate'));
            });
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('posts-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(5, 'desc')
            ->responsive(true)
            ->selectStyleSingle()
            ->buttons([])
            ->language([
                'lengthMenu' => '_MENU_',
                'sProcessing' => __('Loading...'),
                'sZeroRecords' => __('There is no data'),
                'sEmptyTable' => __('There is no data'),
                'sSearchPlaceholder' => __('Search'),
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
            Column::make('title')->title(__('title')),
            Column::make('user')->title(__('user')),
            Column::make('status')->title(__('status')),
            Column::computed('action')->title(__('actions')),
            Column::make('created_at')->title(__('Created At')),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Posts_' . date('YmdHis');
    }
}
