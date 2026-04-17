<?php

namespace App\Http\Controllers;

use App\Models\Bike;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Data for Admin Dashboard
        if ($user->role === 'admin') {
            $stats = [
                'total_users' => User::where('role', '!=', 'admin')->count(),
                'total_bikes' => Bike::count(),
                'total_rentals' => Rental::count(),
                'total_revenue' => Rental::whereIn('status', ['active', 'completed'])->sum('total_price'),
                'pending_rentals' => Rental::where('status', 'pending')->count(),
            ];

            // Chart 1: Monthly Revenue (Last 6 Months)
            $revenueData = Rental::select(DB::raw('MONTH(created_at) as month'), DB::raw('SUM(total_price) as total'))
                ->whereIn('status', ['active', 'completed'])
                ->whereYear('created_at', date('Y'))
                ->groupBy('month')
                ->orderBy('month')
                ->pluck('total', 'month')
                ->all();

            // Fill missing months with 0
            $chartRevenue = [];
            $chartLabels = [];
            for ($i = 1; $i <= 12; $i++) {
                $chartRevenue[] = $revenueData[$i] ?? 0;
                $chartLabels[] = date('M', mktime(0, 0, 0, $i, 1));
            }

            // Chart 2: Rental Status Distribution
            $statusDistribution = Rental::select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status')
                ->all();

            $latestRentals = Rental::with(['user', 'bike'])->latest()->take(5)->get();

            return view('dashboard', compact('stats', 'chartRevenue', 'chartLabels', 'statusDistribution', 'latestRentals'));
        }

        // Data for Owner (Simplified)
        if ($user->role === 'owner') {
            $myBikes = Bike::where('user_id', $user->id)->count();
            // Rentals for my bikes
            $myRentalsCount = Rental::whereHas('bike', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->count();
            $myRevenue = Rental::whereHas('bike', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->whereIn('status', ['active', 'completed'])->sum('total_price');

            return view('dashboard', compact('myBikes', 'myRentalsCount', 'myRevenue'));
        }

        // Renter Logic
        $activeRental = $user->rentals()->whereIn('status', ['pending', 'active', 'paid_confirmation'])->latest()->first();
        $totalTrips = $user->rentals()->where('status', 'completed')->count();
        $totalSpent = $user->rentals()->whereIn('status', ['active', 'completed'])->sum('total_price');
        $recentRentals = $user->rentals()->with('bike')->latest()->take(3)->get();

        return view('dashboard', compact('activeRental', 'totalTrips', 'totalSpent', 'recentRentals'));
    }
}
