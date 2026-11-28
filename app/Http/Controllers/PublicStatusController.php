<?php

namespace App\Http\Controllers;

use App\Models\LaundryTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicStatusController extends Controller
{
    public function index(): View
    {
        return view('status.check');
    }

    public function check(Request $request): View
    {
        $validated = $request->validate([
            'invoice_number' => ['required', 'string', 'max:50'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
        ], [
            'invoice_number.required' => 'Nomor nota wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka, tanda +, tanda hubung, atau spasi.',
        ]);

        $invoiceNumber = Str::upper(trim($validated['invoice_number']));
        $normalizedPhone = (string) preg_replace('/[\s\-]/', '', $validated['phone']);

        $transaction = LaundryTransaction::query()
            ->with([
                'service:id,name',
                'statusHistories:id,laundry_transaction_id,to_status,created_at',
            ])
            ->where('invoice_number', $invoiceNumber)
            ->whereHas('customer', function ($query) use ($normalizedPhone): void {
                $query->whereRaw("REPLACE(REPLACE(phone, ' ', ''), '-', '') = ?", [$normalizedPhone]);
            })
            ->first();

        return view('status.result', [
            'transaction' => $transaction,
            'invoiceNumber' => $invoiceNumber,
        ]);
    }
}
