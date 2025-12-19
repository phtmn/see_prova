<?php

namespace App\Http\Controllers;

use App\Http\Controllers;
use App\Models\{Home, User, Invite, Good,  CollectionPoint, Stuff};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        
        $top3 = User::query()
        ->select('users.*')
        ->with('balance')
        ->leftJoin('balances', 'balances.user_id', '=', 'users.id')
        ->orderByDesc('balances.amount')
        ->limit(3)
        ->get();

        
        $user = Auth::user();
        $users = User::all();

        $invites = Invite::where('user_id', Auth::user()->id)->get();
        $goods = Good::where('user_id', Auth::user()->id)->get();
       // $goods = Good::orderBy('created_at', 'desc')->limit(10)->get();


        $users_all = User::count();
        $totalGoods = $goods->count();
        $collectionpoints_all = CollectionPoint::count();


        $collectionpoints = CollectionPoint::where('user_id', Auth::user()->id)->get();

        return view('home.index', compact('invites', 'users_all', 'top3', 'goods', 'totalGoods', 'collectionpoints', 'collectionpoints_all'));
    }


    public function show($id)
    {
        $user = Auth::user();
        $userShow = User::findOrFail($id);

        // Bens cadastrados pelo usuário que está sendo exibido
        $goods = Good::where('user_id', $userShow->id)->get();

        // Total de bens
        $totalGoods = $goods->count();

        // Exemplo: total de trokin do usuário (ajuste conforme sua tabela/coluna)
        $totalTrokin = $userShow->balance->amount ?? 0;        

        return view('home.show', compact(
            'user',
            'userShow',
            'goods',
            'totalGoods',
            'totalTrokin'
        ));
    }
}
