<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\TransactionResource;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function balance()
    {
        $user = Auth::user();

        return response()->json([
            'success' => true,
            'data' => [
                'balance' => 'Tks ' . $user->balance->amount ?? 0,
            ]
        ]);
    }

    public function transactions()
    {
        $transactions = Auth::user()->transactions()->get();
        return response()->json([
            'success' => true,
            'data' => TransactionResource::collection($transactions),
            'message' => null
        ]);
    }
}
