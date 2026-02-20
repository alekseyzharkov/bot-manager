<?php

namespace App\Managers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Reporters\PaymentReporter;

class PaymentManager
{
    public PaymentReporter $paymentReporter;

    public function __construct(PaymentReporter $paymentReporter)
    {
        $this->paymentReporter = $paymentReporter;
    }

    public function createOrderPayment(User $user, Order $order, $amount): Payment
    {
        $payment = new Payment([
            'type' => Payment::ORDER_TYPE,
            'transaction_type' => Payment::CREDIT_TRANSACTION_TYPE,
            'amount' => $amount,
        ]);
        $payment->order()->associate($order);
        $payment->user()->associate($user);
        $payment->save();

        return $payment;
    }

    public function createCancelPayment(User $user, Order $order, $amount): Payment
    {
        $payment = new Payment([
            'type' => Payment::CANCEL_ORDER_TYPE,
            'transaction_type' => Payment::DEBIT_TRANSACTION_TYPE,
            'amount' => $amount,
        ]);
        $payment->order()->associate($order);
        $payment->user()->associate($user);
        $payment->save();

        return $payment;
    }
}
