@extends('dashboard.layout.main')
@section('title',__('admins'))

@php
    $breadcrumbs = [
        ['label' => __('admins')],
    ];
@endphp

@section('content')
<div class="content-body">
@include('dashboard.layout.breadcrumb')
    <div class="accordion" id="filtersAccordion">
        <div class="card">
            <div class="card-header" id="headingOne">
                <h5 class="mb-0">
                    <button class="btn btn-link btn-filter-collapse" type="button" data-toggle="collapse" data-target="#filterCollapse" aria-expanded="true" aria-controls="filterCollapse">
                        <i class="fas fa-filter"></i> {{ __('Filters') }}
                    </button>
                </h5>

            </div>

            <div id="filterCollapse" class="collapse show" aria-labelledby="headingOne" data-parent="#filtersAccordion">
                <div class="card-body">
                    <form id="filtersForm">
                        <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="statusFilter">{{ __('status') }}</label>
                                        <select id="status-filter" class="form-control">
                                            <option value="">{{ __('show all') }}</option>
                                            <option value="1">{{ __('active') }}</option>
                                            <option value="0">{{ __('inactive') }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="fromDate">{{ __('from') }}</label>
                                        <input type="date" id="fromDate" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="toDate">{{ __('to') }}</label>
                                        <input type="date" id="toDate" class="form-control">
                                    </div>
                                </div>
                            </div>
                        <button type="button" id="resetFilters" class="btn btn-primary">{{ __('Reset') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <section id="column-selectors">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title text-capitalize">{{ __('admins') }}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            <div class="custom-btn">
                                <a href="{{ route('admin.admins.create') }}"
                                    class="btn btn-primary waves-effect waves-light text-capitalize">
                                    <i class="fas fa-plus"></i>&nbsp; {{ __('add new') }}
                                </a>


                            </div>

                            <div class="table-responsive text-capitalize"
                                data-datatable-filter="admins-table"
                                data-filter-config='{"is_active":"#status-filter","fromDate":"#fromDate","toDate":"#toDate"}'>
                                {{ $dataTable->table(['class' => 'table table-striped', 'id' => 'admins-table']) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
@include('dashboard.layout.datatables')

@push('scripts')
{{ $dataTable->scripts() }}


@endpush