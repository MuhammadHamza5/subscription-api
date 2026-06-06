<?php

namespace App\Repositories\Interfaces;

interface UserRepositoryInterface
{
    public function getAllUsers();

    public function getUserById($id);

    public function getSubscriptionHistory($id);

    public function dashboard($id);
}
