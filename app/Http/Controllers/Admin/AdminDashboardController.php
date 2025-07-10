<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicaments;
use App\Models\PasswordResetRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Events\PasswordReset;

class AdminDashboardController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['auth', 'admin']);
    // }

    public function index(Request $request)
    {
        $period = $request->get('period', '7days'); // par défaut : 7 derniers jours

        $stats = [
            'users' => [
                'total' => User::count(),
                'totalmd' => Medicaments::count(),
                'new_this_month' => User::whereMonth('created_at', now()->month)->count(),
            ],
            'medicament' => [
                'total' => Medicaments::count(),
            ],
            'requests' => [
                'total' => PasswordResetRequest::count(),
                'pending' => PasswordResetRequest::where('status', 'pending')->count(),
                'approved' => PasswordResetRequest::where('status', 'approved')->count(),
                'rejected' => PasswordResetRequest::where('status', 'rejected')->count(),
                'today' => PasswordResetRequest::whereDate('created_at', today())->count(),
                'total_amount' => PasswordResetRequest::whereMonth('created_at', now()->month)
                    ->sum('requested_at') ?? 0,
            ]
        ];

        $recentRequests = PasswordResetRequest::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentUsers = User::orderBy('created_at', 'desc')->limit(5)->get();

        $chartData = $this->getChartData($period);

        return view('admin.dashboard', compact('stats', 'recentUsers', 'chartData', 'period', 'recentRequests'));
    }


    private function getChartData($period)
    {
        $labels = collect();
        $values = collect();

        if ($period === '7days') {
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $count = User::whereDate('created_at', $date)->count();
                $labels->push($date->format('d/m'));
                $values->push($count);
            }
        } elseif ($period === '30days') {
            for ($i = 29; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $count = User::whereDate('created_at', $date)->count();
                $labels->push($date->format('d/m'));
                $values->push($count);
            }
        } elseif ($period === '3months') {
            for ($i = 2; $i >= 0; $i--) {
                $month = Carbon::now()->subMonths($i);
                $count = User::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count();
                $labels->push($month->format('M Y')); // exemple : "Avr 2025"
                $values->push($count);
            }
        }

        return [
            'labels' => $labels->toArray(),
            'values' => $values->toArray()
        ];
    }
}
