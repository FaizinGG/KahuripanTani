<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const BACKFILL_NOTE = 'Pencatatan uang muka awal saat penjualan';

    public function up(): void
    {
        $receivables = DB::table('receivables')
            ->join('sales', 'sales.id', '=', 'receivables.sale_id')
            ->where('sales.payment_type', 'debt')
            ->where('receivables.paid_amount', '>', 0)
            ->select([
                'receivables.id',
                'receivables.amount',
                'receivables.paid_amount',
                'receivables.created_by',
                'receivables.created_at',
                'sales.user_id',
                'sales.payment_method',
                'sales.created_at as sale_created_at',
            ])
            ->get();

        foreach ($receivables as $receivable) {
            $recordedPayments = (int) DB::table('receivable_payments')
                ->where('receivable_id', $receivable->id)
                ->sum('amount');
            $unrecordedAmount = min((int) $receivable->amount, (int) $receivable->paid_amount) - $recordedPayments;

            if ($unrecordedAmount <= 0) {
                continue;
            }

            DB::table('receivable_payments')->insert([
                'receivable_id' => $receivable->id,
                'user_id' => $receivable->created_by ?: $receivable->user_id,
                'amount' => $unrecordedAmount,
                'payment_method' => in_array($receivable->payment_method, ['cash', 'transfer', 'qris'], true)
                    ? $receivable->payment_method
                    : 'cash',
                'reference_number' => null,
                'notes' => self::BACKFILL_NOTE,
                'paid_at' => $receivable->sale_created_at ?: $receivable->created_at,
                'created_at' => $receivable->sale_created_at ?: $receivable->created_at,
                'updated_at' => $receivable->sale_created_at ?: $receivable->created_at,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('receivable_payments')
            ->where('notes', self::BACKFILL_NOTE)
            ->delete();
    }
};
