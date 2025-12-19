<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\StuffApiResource;
use App\Models\Award;
use App\Models\Stuff;
use App\Services\TrokinService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StuffController extends Controller
{
    public function index()
    {
        return StuffApiResource::collection(Stuff::where('user_id', Auth::user()->id)->get());
    }

    public function show(Stuff $stuff)
    {
        return response()->json([
            'success' => true,
            'data' => new StuffApiResource($stuff),
            'message' => null
        ], 200);
    }

    public function store(Request $request)
    {
        $data = $request->all();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('/stuffs');
            $data['image'] = $path;
        }

        #getUser
        $user = Auth::user();

        #stuff atualizado
        $data['user_id'] = $user->id;
        $data['amount'] = 0;
        $data['slug'] = Str::slug($request->title);

        #adicionar o uf do profile ao bem se existir
        if ($user->profile?->address_state) {
            $data['uf'] = $user->profile->address_state;
        }

        $stuff = Stuff::create($data);

        #adiciona trokin na wallet
        $trokinService = new TrokinService($user);
        $trokinService->deposit(Award::CREATE_STUFF);

        return  response()->json([
            'success' => true,
            'data' => new StuffApiResource($stuff),
            'message' => "Bem criado com sucesso!"
        ], 200);
    }

    public function update(Request $request, Stuff $stuff)
    {
        $data = $request->all();

        if ($request->hasFile('image')) {

            if ($stuff->image) {
                Storage::delete($stuff->image);
            }
            $path = $request->file('image')->store('/stuffs');
            $data['image'] = $path;
        }

        $data['slug'] = Str::slug($request->title);
        $stuff->update($data);

        return  response()->json([
            'success' => true,
            'data' => new StuffApiResource($stuff),
            'message' => "Bem atualizado com sucesso!"
        ], 200);
    }

    public function destroy(Stuff $stuff)
    {
        $stuff->image ? Storage::delete($stuff->image) : null;
        $stuff->delete();

        return  response()->json([
            'success' => true,
            'data' => null,
            'message' => "Bem removido com sucesso!"
        ], 204);
    }
}
