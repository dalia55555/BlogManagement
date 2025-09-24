<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    public function index(Request $request)
    {
        $year = (int) $request->input('year', now()->year);
        $month = $request->input('month');

        $data['chart_data'] = 1;
        $data['selected_year'] = 1;
        $data['selected_month'] = 1;

        $data['total_orders'] = 1;
        $data['today_total_orders'] = 1;
        $data['users_count'] = 1;
        $data['users_count_last_month'] =1;

        $data['drivers_count'] = 1;
        $data['online_drivers_count'] = 1;

        $data['total_income'] = 1;
        $data['today_total_income'] = 1;

        return view('dashboard.index', $data);
    }

    public function canceledOrdersByReason(Request $request)
    {
        $month = $request->input('month', null);
        $data = [];

        return response()->json($data);
    }

    public function OrderChart(Request $request)
    {
        $year = (int) $request->input('year', now()->year);
        $month = $request->input('month');

        return [];
    }

    public function getAverageRatings(Request $request)
    {
        $month = $request->input('month', null);

        return [];
    }

    public function getCommissionSumByMonth(Request $request)
    {
        $month = $request->input('month', null); // Get the month from the request, default to null if not set
        $year = $request->input('year', null); // Get the year from the request, default to null if not set

        // Call the repository method for commission sum by month
        return [];

    }
}
