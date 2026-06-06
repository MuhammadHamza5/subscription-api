<?php

namespace App\Http\Controllers;

use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private UserRepositoryInterface $repository
    ) {}

    public function index($id)
    {
        return response()->json(
            $this->repository->dashboard($id)
        );
    }
}
