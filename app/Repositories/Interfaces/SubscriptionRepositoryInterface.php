<?php

namespace App\Repositories\Interfaces;

interface SubscriptionRepositoryInterface
{
    public function getAllSubscriptions();

    public function purchase(array $data);
}
