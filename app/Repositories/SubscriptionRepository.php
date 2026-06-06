<?php

namespace App\Repositories;

use App\Models\Payment;
use App\Models\Subscription;
use App\Repositories\Interfaces\SubscriptionRepositoryInterface;

class SubscriptionRepository implements SubscriptionRepositoryInterface
{
    public function getAllSubscriptions()
    {
        return Subscription::all();
    }

    public function purchase(array $data)
    {
        return Payment::create([
            'user_id' => $data['user_id'],
            'subscription_id' => $data['subscription_id'],
            'amount' => $data['amount'],
            'payment_date' => now(),
            'payment_status' => 'success'
        ]);
    }
}
