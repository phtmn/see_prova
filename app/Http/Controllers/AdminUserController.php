<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Services\TrokinService;
use Session;

class AdminUserController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $data = User::all();

        return view('admin.users.index', compact('data', 'user'));
    }

    public function transaction(Request $request)
    {
        $user = User::find($request->userId);

        if (!$user) {
            Session::flash('error', 'Usuário não localizado!');
        }

        if ($request->amount == 0) {
            Session::flash('error', 'Informe um valor válido');
        }

        $wallet = $user->balance()->firstOrCreate([]);

        if ($request->type == 'credit') {
            $response = $wallet->deposit($user, $request->amount, 'CREDITO SISTEMA');
        }

        if ($request->type == 'debit') {

            $response = $wallet->withdraw($user, $request->amount, 'DEBITO SISTEMA');
        }

        return $response;
    }

}
