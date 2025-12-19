<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\InviteResource;
use App\Http\Resources\MemberResource;
use App\Mail\InviteMember;
use App\Models\Invite;
use Illuminate\Http\Request;
use App\Models\Member;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

use function PHPUnit\Framework\isNull;

class InviteController extends Controller
{
    public function index()
    {
        return InviteResource::collection(Invite::all()->where('user_id', Auth::User()->id));
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['user_id'] = Auth::user()->id;
        $data['token'] = "inv_" . Auth::user()->id . "_" . Str::random(32);
        $data['expires_at'] = now()->addDays(7);

        $invite = Invite::create($data);

        Mail::to($request->email)->send(new InviteMember($invite));

        return response()->json([
            "success" => true,
            "data" => $data,
            "message" => "Convite enviado para o email do convidado(a)."
        ]);
    }

    public function destroy($id)
    {
        $invite = Invite::find($id);
        $invite->delete();

        return response()->json([
            "success" => true,
            "data" => [],
            "message" => "Convite removido."
        ]);
    }
}
