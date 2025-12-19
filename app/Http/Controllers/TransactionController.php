<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Services\TrokinService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Auth::user()->transactions()->latest()->get();
        return view('transactions.index', compact('transactions'));
    }

    public function transfer(Request $request)
    {

        Log::info('receiver =>>' . $request->receiver);
        Log::info('amount =>>' . $request->amount);

        $user = Auth::user();
        $profile = $user->profile;

        $receiver = Profile::where('phone', $request->receiver)->first();

        if (!$receiver) {
            return response()->json([
                'success' => false,
                'message' => 'Não existe um contato para o whatsapp informado'
            ]);
        }

        if ($receiver->phone == $profile->phone) {
            return response()->json([
                'success' => false,
                'message' => 'Você não pode fazer uma transferÊncia para o seu número'
            ]);
        }

        $trokinService = new TrokinService($user);
        $ret = $trokinService->transfer($request->amount, $receiver->user);

        return response()->json($ret);
    }
}
