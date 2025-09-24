<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="rtl">
<!-- BEGIN: Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="Vuexy admin is super flexible, powerful, clean &amp; modern responsive bootstrap 4 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Vuexy admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="PIXINVENT">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title> UFO || @yield('title') </title>
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    @livewireStyles

@include('dashboard.layout.styles')
<!-- SOS Alerts CSS -->
<link rel="stylesheet" href="{{ asset('_dashboard/css/sos-alerts.css') }}">
@stack('styles')
</head>
<!-- END: Head-->

<!-- BEGIN: Body-->

@php
$locale = app()->getLocale();
@endphp

<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
<nav class="header-navbar navbar-expand-lg navbar navbar-with-menu floating-nav navbar-light navbar-shadow">
    <div class="navbar-wrapper">
        <div class="navbar-container content">
            <div class="navbar-collapse" id="navbar-mobile"style="min-height: 73px; display: flex; flex-wrap: wrap;">
                <div class="mr-auto float-left bookmark-wrapper d-flex align-items-center">
                    <ul class="nav navbar-nav">
                        <li class="nav-item mobile-menu d-xl-none mr-auto"><a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i class="ficon feather icon-menu"></i></a></li>
                    </ul>
                    <div class="text-top-bar" style="padding: 10px 0">
                        <h3 class="text-primary">{{ __('Welcome Back') }} , admin</h3>
                        <p style="font-size: 14px; margin-bottom: 0px; text-transform: capitalize">{{ __('today is') }} {{ Carbon\Carbon::now()->isoFormat('dddd, Do MMMM YYYY') }}</p>
                    </div>
                </div>
                <ul class="navbar-nav flex-row align-items-center">
                    <li class="nav-item dropdown-language dropdown">
                        <a class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-text-secondary rounded-pill waves-effect" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ asset('images/language.svg') }}" alt="switcher language">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end header">
                        <li>
                            <a class="nav-link dropdown-item" href="{{ route('change-language', ['lang' => ($locale === 'en' ? 'ar' : 'en')]) }}" style="font-size: 14px">
                                <span>{{ $locale === 'en' ? __('Arabic') : __('English') }}</span>
                            </a>
                        </li>
                        <!-- <li>
                            <a class="nav-link dropdown-item" href="{{ route('change-language', ['lang' => (app()->getLocale() === 'en' ? 'ar' : 'ar')]) }}" style="font-size: 14px">
                                <span>{{ __('Arabic') }}</span>
                            </a>
                        </li> -->
                        </ul>
                    </li>
                    <!--/ Language -->


                    <!-- User -->
                    {{-- @if($user)
                    <li class="nav-item navbar-dropdown dropdown-user dropdown">
                        <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="avatar avatar-online">
                            <img src="{{ asset('images/profile.png') }}" alt="profile picture" class="rounded-circle" style="width: 40px">
                        </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end header" style="padding: 8px 16px">
                        <li>
                            
                            <a class="dropdown-item mt-0 waves-effect" href="{{route('admin.admin-profile.edit')}}">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 me-2">
                                <div class="avatar avatar-online">
                                    <img src="{{ asset('images/profile.png') }}" alt="profile picture" class="rounded-circle" style="width: 40px">
                                </div>
                                </div>
                                <div class="flex-grow-1">
                                            <h6 class="mb-0">{{ $user->name }}</h6>
                                <small class="text-body-secondary">Admin</small>
                                </div>
                            </div>
                            </a>
                            @endif --}}
                        </li>
                        <li>
                            <div class="dropdown-divider"></div>
                        </li>
                        <li>
                            <div>
                            <button class="btn btn-sm btn-danger d-flex justify-content-center align-items-center waves-effect waves-light gap-2" style="width: 100%" onclick="$('#logout-form').submit()">
                                <small class="align-middle" style="font-size: 13px">{{ __('Logout') }}</small>
                                <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="#FFF"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-logout"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" /><path d="M9 12h12l-3 -3" /><path d="M18 15l3 -3" /></svg>
                            </button>
                            </div>
                        </li>
                        </ul>
                    </li>
                    <!--/ User -->
                </ul>
                <!-- <ul class="nav navbar-nav float-right">
                    <li class="dropdown dropdown-language nav-item">
                        <a class="nav-link" href="{{ route('change-language', ['lang' => (app()->getLocale() === 'ar' ? 'en' : 'ar')]) }}">
                            {{ app()->getLocale() === 'ar' ? __('English') : __('Arabic') }}
                        </a>
                    </li>
                    <li class="nav-item d-none d-lg-block">
                        <a class="nav-link" onclick="$('#logout-form').submit()" href="#"><i class="feather icon-power"></i> </a></li>

                    <li class="nav-item d-none d-lg-block"><a class="nav-link nav-link-expand"><i class="ficon feather icon-maximize"></i></a></li>
                </ul> -->
            </div>
        </div>
    </div>
</nav>

<!-- BEGIN: Header-->
<div class="content-overlay"></div>

<!-- END: Header-->

@yield('modals')
<div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body text-center" id="edit-model-content">

            </div>
        </div>
    </div>
</div>
<!-- BEGIN: Main Menu-->
@include('dashboard.layout.sidebar')
<!-- END: Main Menu-->

<!-- BEGIN: Content-->
<div class="app-content content">
    <div class="content-overlay"></div>
    <div class="content-wrapper">
        @yield('content')
    </div>
</div>
<!-- END: Content-->

<div class="sidenav-overlay"></div>
<div class="drag-target"></div>

<!-- BEGIN: Footer-->
{{--<footer class="footer footer-static footer-light">
    <p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2020<a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafted & Made with<i class="feather icon-heart pink"></i></span>
    </p>
</footer>--}}
<!-- END: Footer-->

@include('dashboard.layout.scripts')
@stack('scripts')
@livewireScripts

<!-- SOS Alerts JavaScript -->
@include('dashboard.layout.sos-alrts-js')

<!-- SOS Notification Counter JavaScript -->
<script src="{{ asset('_dashboard/js/sos-notification-counter.js') }}?v={{ time() }}"></script>

<!-- Initialize SOS Counter -->
<script>
    // Ensure the counter is initialized after page load
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Main layout loaded, ensuring SOS counter is initialized');
        if (typeof window.fetchUnreadCount === 'function') {
            setTimeout(function() {
                window.fetchUnreadCount();
            }, 2000);
        }
    });
</script>


</body>
@livewireScripts
<!-- END: Body-->

</html>

