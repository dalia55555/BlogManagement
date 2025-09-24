@extends('dashboard.layout.main')
@section('title',__('edit'))

@php
    $breadcrumbs = [
        ['label' => __('admins'), 'url' => route('admin.admins.index')],
        ['label' => __('edit admin')],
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
                            <h4 class="card-title text-capitalize"> {{__('edit')}}</h4>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <a  href="{{route('admin.admins.index')}}" class="btn btn-primary mb-2 waves-effect waves-light">&nbsp; {{ __('show all') }}</a>
                                <form method="POST" action="{{ route('admin.admins.update', $admin) }}"  enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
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
