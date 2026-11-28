<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateTransactionStatusRequest;
use App\Models\LaundryTransaction;
use App\Models\StatusHistory;
use App\TransactionStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class TransactionStatusController extends Controller
{
    public function update(UpdateTransactionStatusRequest $request, LaundryTransaction $transaction): RedirectResponse
    {
        $data = $request->validated();
        $previousStatus = $transaction->status;
        $newStatus = TransactionStatus::from($data['status']);

        DB::transaction(function () use ($transaction, $data, $previousStatus, $newStatus): void {
            $transaction->status = $newStatus;

            if ($newStatus === TransactionStatus::Selesai) {
                $transaction->completed_at = now();
            }

            $transaction->save();

            StatusHistory::query()->create([
                'laundry_transaction_id' => $transaction->id,
                'from_status' => $previousStatus,
                'to_status' => $newStatus,
                'changed_by' => auth()->id(),
                'notes' => $data['notes'] ?? null,
            ]);
        });

        return back()->with('status', 'Status diperbarui menjadi '.$newStatus->label().'.');
    }
}
