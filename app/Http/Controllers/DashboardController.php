<?php

namespace App\Http\Controllers;

use App\Models\LaundryTransaction;
use App\TransactionStatus;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', LaundryTransaction::class);

        $statusCounts = LaundryTransaction::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentTransactions = LaundryTransaction::query()
            ->with(['customer:id,name', 'service:id,name'])
            ->latest('entered_at')
            ->latest('id')
            ->take(5)
            ->get();

        return view('dashboard', [
            'totalOrders' => LaundryTransaction::query()->count(),
            'activeOrders' => LaundryTransaction::query()
                ->where('status', '!=', TransactionStatus::Selesai->value)
                ->count(),
            'totalRevenue' => (float) LaundryTransaction::query()->sum('total_amount'),
            'todayRevenue' => (float) LaundryTransaction::query()
                ->whereDate('entered_at', today())
                ->sum('total_amount'),
            'statusCounts' => $statusCounts,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}
