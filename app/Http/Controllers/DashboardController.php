<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Booking;
use App\Models\Transaction;
use App\Models\TourismPackage;
use App\Models\Homestay;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            $revenueChartLabels = collect();
            $revenueChartData = collect();
            
            // Get last 6 months revenue
            for ($i = 5; $i >= 0; $i--) {
                $month = now()->subMonths($i);
                $revenueChartLabels->push($month->format('M'));
                $revenueChartData->push(
                    Transaction::where('status', 'success')
                        ->whereMonth('created_at', $month->month)
                        ->whereYear('created_at', $month->year)
                        ->sum('final_amount')
                );
            }

            $data = [
                'total_users' => User::where('role', User::ROLE_CUSTOMER)->count(),
                'total_bookings' => Booking::count(),
                'total_revenue' => Transaction::where('status', 'success')->sum('final_amount'),
                'total_packages' => TourismPackage::count(),
                'chart_labels' => $revenueChartLabels,
                'chart_data' => $revenueChartData,
            ];
            return view('admin.dashboard.super', compact('data'));
        }

        if ($user->isVillageAdmin()) {
            $data = [
                'managed_tourism' => TourismPackage::where('created_by', $user->id)->count(),
                'booking_stats' => Booking::whereHas('tourismPackage', function ($query) use ($user) {
                    $query->where('created_by', $user->id);
                })->count(),
                'homestay_stats' => Homestay::where('created_by', $user->id)->count(),
            ];
            return view('admin.dashboard.village', compact('data'));
        }

        abort(403);
    }
}
