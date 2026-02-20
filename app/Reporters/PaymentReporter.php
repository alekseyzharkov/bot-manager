<?php

namespace App\Reporters;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\Query\Expression;
use Illuminate\Support\Facades\DB;

class PaymentReporter
{
    public function orderSpent(Order $order): Payment
    {
        return Payment::where('payments.order_id', $order->id)
            ->addSelect(
                $this->totalAmount(),
                'payments.order_id'
            )
            ->groupBy('payments.order_id')
            ->first();
    }

    private function totalAmount(): Expression
    {
        return DB::raw("
                    sum(
                        CASE
                            WHEN payments.transaction_type = 'credit'
                                THEN payments.amount
                            WHEN payments.transaction_type = 'debit'
                                THEN -payments.amount
                            ELSE 0
                        END
                    ) as amount
                ");
    }
}
