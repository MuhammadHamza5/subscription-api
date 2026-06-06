<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $subscriptions = Subscription::all();

        foreach ($users as $user) {

            Payment::create([
                'user_id' => $user->id,
                'subscription_id' => $subscriptions->random()->id,
                'amount' => rand(500, 2000),
                'payment_date' => now(),
                'payment_status' => 'success'
            ]);
        }
    }
}
