<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchaseSubscriptionRequest;
use App\Http\Resources\SubscriptionResource;
use App\Repositories\Interfaces\SubscriptionRepositoryInterface;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function __construct(
        private SubscriptionRepositoryInterface $repository
    ) {}

    public function index()
    {
        return SubscriptionResource::collection(
            $this->repository->getAllSubscriptions()
        );
    }

    public function purchase(PurchaseSubscriptionRequest $request)
    {
        $payment = $this->repository->purchase(
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Subscription purchased successfully',
            'data' => $payment
        ]);
    }
}
