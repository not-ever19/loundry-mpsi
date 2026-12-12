<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLaundryTransactionRequest;
use App\Models\Customer;
use App\Models\LaundryService;
use App\Models\LaundryTransaction;
use App\Models\StatusHistory;
use App\Support\RoleRoute;
use App\TransactionStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LaundryTransactionController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', LaundryTransaction::class);

        $status = TransactionStatus::fromValue($request->string('status')->toString());

        $transactions = LaundryTransaction::query()
            ->with(['customer:id,name,phone', 'service:id,name'])
            ->search($request->string('search')->toString())
            ->withStatus($status)
            ->enteredBetween($request->input('from'), $request->input('to'))
            ->latest('entered_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('transactions.index', [
            'transactions' => $transactions,
            'statuses' => TransactionStatus::options(),
            'filters' => $request->only(['search', 'status', 'from', 'to']),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', LaundryTransaction::class);

        $submissionToken = Str::random(40);
        session()->put('transaction_submission_token', $submissionToken);

        $tokens = session()->get('transaction_submission_tokens', []);
        $tokens[] = $submissionToken;
        session()->put('transaction_submission_tokens', array_slice($tokens, -20));

        return view('transactions.create', [
            'customers' => Customer::query()->orderBy('name')->get(['id', 'name', 'phone']),
            'services' => LaundryService::query()->active()->orderBy('name')->get(['id', 'name', 'price_per_kg']),
            'submissionToken' => $submissionToken,
        ]);
    }

    public function store(StoreLaundryTransactionRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $transaction = DB::transaction(function () use ($data): LaundryTransaction {
            $customer = $this->resolveCustomer($data);
            $service = LaundryService::query()->findOrFail($data['laundry_service_id']);

            $transaction = new LaundryTransaction([
                'customer_id' => $customer->id,
                'laundry_service_id' => $service->id,
                'weight_kg' => $data['weight_kg'],
                'price_per_kg' => $service->price_per_kg,
                'status' => TransactionStatus::Diterima,
                'entered_at' => $data['entered_at'],
                'created_by' => auth()->id(),
                'notes' => $data['notes'] ?? null,
            ]);

            $transaction->invoice_number = $this->generateInvoiceNumber();
            $transaction->recalculateTotal();
            $transaction->save();

            StatusHistory::query()->create([
                'laundry_transaction_id' => $transaction->id,
                'from_status' => null,
                'to_status' => TransactionStatus::Diterima,
                'changed_by' => auth()->id(),
                'notes' => 'Transaksi dibuat.',
            ]);

            return $transaction;
        });

        $submittedToken = (string) $request->input('submission_token');
        $tokens = array_values(array_filter(
            (array) $request->session()->get('transaction_submission_tokens', []),
            fn (mixed $token): bool => is_string($token) && ! hash_equals($token, $submittedToken),
        ));
        $request->session()->put('transaction_submission_tokens', $tokens);

        if (hash_equals((string) $request->session()->get('transaction_submission_token', ''), $submittedToken)) {
            $request->session()->forget('transaction_submission_token');
        }

        return redirect()->to(RoleRoute::url('transactions.show', $transaction))
            ->with('status', 'Transaksi berhasil disimpan dengan nomor nota '.$transaction->invoice_number.'.');
    }

    public function show(LaundryTransaction $transaction): View
    {
        Gate::authorize('view', $transaction);

        $transaction->load([
            'customer:id,name,phone',
            'service:id,name,price_per_kg',
            'createdBy:id,name',
            'statusHistories.changedBy:id,name',
        ]);

        return view('transactions.show', [
            'transaction' => $transaction,
            'nextStatus' => $transaction->status->next(),
        ]);
    }

    public function note(LaundryTransaction $transaction): View
    {
        Gate::authorize('view', $transaction);

        $transaction->load(['customer:id,name,phone', 'service:id,name,price_per_kg']);

        return view('transactions.note', ['transaction' => $transaction]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function resolveCustomer(array $data): Customer
    {
        if (! empty($data['customer_id'])) {
            return Customer::query()->findOrFail($data['customer_id']);
        }

        return Customer::query()->create([
            'name' => $data['new_customer_name'],
            'phone' => $data['new_customer_phone'],
            'email' => $data['new_customer_email'] ?? null,
            'address' => $data['new_customer_address'] ?? null,
        ]);
    }

    private function generateInvoiceNumber(): string
    {
        do {
            $invoiceNumber = 'INV-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (LaundryTransaction::query()->where('invoice_number', $invoiceNumber)->exists());

        return $invoiceNumber;
    }
}
