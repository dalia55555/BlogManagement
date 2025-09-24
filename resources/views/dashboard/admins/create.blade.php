@extends('dashboard.layout.main')
@section('title', __('add new'))

@php
    $breadcrumbs = [
        ['label' => __('admins'), 'url' => route('admin.admins.index')],
        ['label' => __('add new admin')],
    ];
@endphp


@section('content')
    <div class="content-body">
    @include('dashboard.layout.breadcrumb')
        <section id="basic-input">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title text-capitalize">{{ __('add new') }}</h4>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <a  href="{{route('admin.admins.index')}}" class="btn btn-primary mb-2 waves-effect waves-light">&nbsp; {{ __('show all') }} </a>
                                <form method="POST" action="{{ route('admin.admins.store') }}" enctype="multipart/form-data">
                                    @csrf                              
                                    @include('dashboard.admins.form')
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
