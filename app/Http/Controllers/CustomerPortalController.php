<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\LaundryTransaction;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CustomerPortalController extends Controller
{
    public function index(): View
    {
        $customer = Customer::query()->where('user_id', auth()->id())->first();

        $transactions = $customer?->transactions()
            ->with('service:id,name')
            ->latest('entered_at')
            ->latest('id')
            ->paginate(10);

        return view('portal.index', [
            'customer' => $customer,
            'transactions' => $transactions,
        ]);
    }

    public function show(LaundryTransaction $transaction): View
    {
        Gate::authorize('view', $transaction);

        $transaction->load(['service:id,name', 'statusHistories:id,laundry_transaction_id,to_status,created_at']);

        return view('portal.show', ['transaction' => $transaction]);
    }
}
