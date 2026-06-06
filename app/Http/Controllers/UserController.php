<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Resources\PaymentResource;
use App\Http\Resources\UserDetailResource;
use App\Http\Resources\UserResource;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    public function index()
    {
        return UserResource::collection(
            $this->userRepository->getAllUsers()
        );
    }

    public function show($id)
    {
        return new UserDetailResource(
            $this->userRepository->getUserById($id)
        );
    }

    public function subscriptions($id)
    {
        return PaymentResource::collection(
            $this->userRepository->getSubscriptionHistory($id)
        );
    }
    public function store(StoreUserRequest $request)
    {
        $user = $this->userRepository->createUser(
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'User created successfully',
            'data' => $user
        ], 201);
    }
}
