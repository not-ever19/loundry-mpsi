<?php

namespace App\Http\Controllers;

use App\Models\LaundryTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewReports', LaundryTransaction::class);

        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
            'group' => ['nullable', 'in:harian,mingguan,bulanan'],
        ]);

        $from = $validated['from'] ?? today()->startOfMonth()->toDateString();
        $to = $validated['to'] ?? today()->toDateString();

        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        $group = $validated['group'] ?? 'harian';

        $transactions = LaundryTransaction::query()
            ->with(['customer:id,name', 'service:id,name'])
            ->enteredBetween($from, $to)
            ->latest('entered_at')
            ->latest('id')
            ->get();

        $grouped = $transactions
            ->groupBy(function (LaundryTransaction $transaction) use ($group): string {
                return match ($group) {
                    'mingguan' => $transaction->entered_at->copy()->startOfWeek(Carbon::MONDAY)->toDateString(),
                    'bulanan' => $transaction->entered_at->format('Y-m'),
                    default => $transaction->entered_at->toDateString(),
                };
            })
            ->map(function ($rows, string $key) use ($group): array {
                return [
                    'label' => $this->groupLabel($key, $group),
                    'count' => $rows->count(),
                    'revenue' => (float) $rows->sum(fn (LaundryTransaction $transaction): float => (float) $transaction->total_amount),
                    'transactions' => $rows,
                ];
            })
            ->sortKeys();

        return view('reports.index', [
            'transactions' => $transactions,
            'grouped' => $grouped,
            'totalCount' => $transactions->count(),
            'totalRevenue' => (float) $transactions->sum(fn (LaundryTransaction $transaction): float => (float) $transaction->total_amount),
            'filters' => ['from' => $from, 'to' => $to, 'group' => $group],
        ]);
    }

    private function groupLabel(string $key, string $group): string
    {
        return match ($group) {
            'mingguan' => 'Minggu mulai '.$key,
            'bulanan' => Carbon::createFromFormat('Y-m', $key)->format('m/Y'),
            default => Carbon::createFromFormat('Y-m-d', $key)->format('d/m/Y'),
        };
    }
}
