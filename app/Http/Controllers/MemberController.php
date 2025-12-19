<?php

namespace App\Http\Controllers;

use App\Mail\InviteMember;
use App\Models\{Home, User, Invite, Good, CollectionPoint};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class MemberController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $data = Invite::all()->where('user_id', Auth::User()->id);

        return view('members.index', compact('data', 'user'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['user_id'] = Auth::user()->id;
        $data['token'] = "inv_" . Auth::user()->id . "_" . Str::random(32);
        $data['expires_at'] = now()->addDays(5);

        $invite = Invite::create($data);

        // Mail::to($request->email)->send(new InviteMember($invite));

        return redirect()->route('members.index')->with('success', 'Convite enviado por e-mail');
    }

    public function destroy($id)
    {
        $invite = Invite::find($id);
        $invite->delete();

        return redirect()->route('members.index');
    }

    public function search()
    {
        $user = Auth::user();
        $data = User::all();
        $users = User::orderBy('updated_at', 'desc')->paginate(3);
                      
        return view('members.search', compact('data', 'users'));
    }

    public function search_v2(Request $request)
    {
        $user = Auth::user();

        // Você pode adicionar lógica de busca conforme necessário
        // Exemplo de busca por nome:
        $query = $request->input('query');
        $users = User::where('name', 'like', "%{$query}%")
                     ->orderBy('updated_at', 'desc')
                     ->get();

        return view('members.search', compact('users'));
    }

    public function show($id)
    {
       
        $user = Auth::User();
        $userShow = User::findOrFail($id);

        $invites = Invite::where('user_id', Auth::user()->id)->get();
      
        $goods = Good::where('user_id', Auth::user()->id)->get();
        
        $users_all = User::count();
        $goods_all = Good::count();
        $collectionpoints_all = CollectionPoint::count();
        
        
        $collectionpoints = CollectionPoint::where('user_id', Auth::user()->id)->get();

        return view('home.index', compact( 'userShow','invites', 'users_all', 'goods', 'goods_all', 'collectionpoints', 'collectionpoints_all'));
    }

    
}
