@extends('dashboard.layout.main')
@push('styles')
    <link rel="stylesheet" href="{{ asset('_dashboard/app-assets/vendors/css/charts/apexcharts.css') }}">
    <style>
        .stats .cards {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px
        }

        .stats h2 {
            margin-bottom: 50px;
        }

        .stats .card {
            box-shadow: 0 4px 25px 0 rgba(0, 0, 0, 0.1) !important;
            width: 250px;
        }

        .card-text {
            color: #000 !important;
            margin-top: 20px;
        }
    </style>
@endpush
@section('title', __('main page'))

@section('content')

    <div class="content-header row">
    </div>
    <div class="content-body home-page">
        <!-- Dashboard Analytics Start -->
        <section id="dashboard-analytics">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="card bg-analytics text-white">
                        <div class="card-content">
                            <div class="card-body text-center">
                                <div class="stats">
                                    <h2>{{ __('Statistics') }}</h2>
                                    <div class="cards">
                                        <div class="card">
                                            <div class="card-body custom-home-card">
                                                <h5 class="card-title">{{ __('Total users') }}</h5>
                                                <p class="card-text">{{ $total_orders }}</p>
                                            </div>
                                        </div>
                                        <div class="card">
                                            <div class="card-body custom-home-card">
                                                <h5 class="card-title">{{ __("Today's posta") }}</h5>
                                                <p class="card-text">{{ $today_total_orders }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
        <section id="monthly-orders-chart" class="mt-4">
            <div class="row">
        </section>


        <!-- Dashboard Analytics end -->
    </div>

@endsection
