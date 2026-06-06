<?php

namespace Database\Seeders;

use App\Models\Subscription;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Subscription::insert([
            [
                'plan_name' => 'Basic',
                'plan_price' => 499,
                'duration_days' => 30,
                'description' => 'Basic Plan'
            ],
            [
                'plan_name' => 'Standard',
                'plan_price' => 999,
                'duration_days' => 90,
                'description' => 'Standard Plan'
            ],
            [
                'plan_name' => 'Premium',
                'plan_price' => 1999,
                'duration_days' => 365,
                'description' => 'Premium Plan'
            ]
        ]);
    }
}
