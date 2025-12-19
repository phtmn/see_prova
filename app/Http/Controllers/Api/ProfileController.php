<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\ProfileResource;
use App\Models\Award;
use App\Models\Profile;
use App\Services\TrokinService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $state = config('admin.states');
        $profile = Profile::firstOrCreate(['user_id' => Auth::user()->id]);

        return response()->json([
            'success' => true,
            'data' => [
                'profile' => new ProfileResource(($profile)),
                'state' => $state
            ],
            'message' => null
        ], 200);
    }

    public function update(Request $request)
    {
        $data = $request->except(['image', 'email', 'name']);

        if ($request->hasFile('image')) {
            if ($request->user()->profile->image) {
                Storage::delete($request->user->profile->image);
            }
            $path = $request->file('image')->store('/avatars');
            $data['avatar'] = $path;
        }

        $user = Auth::user();
        $user->name = $request->name;
        $user->save();

        $profile = Profile::updateOrCreate([
            'user_id' => $user->id
        ], $data);

        #adiciona trokin na wallet
        $trokinService = new TrokinService($user);
        $trokinService->deposit(Award::UPDATE_PROFILE);

        return response()->json([
            'success' => true,
            'data' => [
                'profile' => new ProfileResource(($profile))
            ],
            'message' => "Perfil Atualizado com sucesso!"
        ], 200);
    }
}
