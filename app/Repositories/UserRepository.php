<?php

namespace App\Repositories;

use App\Models\Payment;
use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class UserRepository implements UserRepositoryInterface
{
    public function getAllUsers()
    {
        return User::paginate(10);
    }

    public function getUserById($id)
    {
        return User::with([
            'payments.subscription'
        ])->findOrFail($id);
    }

    public function getSubscriptionHistory($id)
    {
        return Payment::with('subscription')
            ->where('user_id', $id)
            ->latest()
            ->get();
    }

    public function dashboard($id)
    {
        $user = User::findOrFail($id);

        $lastPayment = Payment::with('subscription')
            ->where('user_id', $id)
            ->latest()
            ->first();

        return [
            'user_details' => $user,
            'active_plan' => $lastPayment?->subscription,
            'total_subscriptions' => Payment::where('user_id', $id)->count(),
            'total_payments' => Payment::where('user_id', $id)->sum('amount'),
            'last_payment_date' => $lastPayment?->payment_date
        ];
    }
    public function createUser(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone_number' => $data['phone_number'],
            'dob' => $data['dob'],
            'gender' => $data['gender'],
            'emp_type' => $data['emp_type'],
            'password' => Hash::make($data['password'])
        ]);
    }
}
