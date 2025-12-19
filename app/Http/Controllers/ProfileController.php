<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Award;
use App\Models\Profile;
use App\Services\TrokinService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{

    public function edit(Request $request): View
    {
        $profile = Profile::firstOrCreate(['user_id' => Auth::user()->id]);

        return view('profile.edit', [
            'profile' => $profile
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $data = $request->except(['image', 'email', 'name']);

        $request->validate([
            'phone' => Rule::unique('profiles')->ignore(Auth::user()->id, 'user_id')
        ], [
            'phone.unique' => 'O telefone informado já está em uso. Por favor, utilize um telefone diferente!'
        ]);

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

        Profile::updateOrCreate([
            'user_id' => $user->id
        ], $data);

        #adiciona trokin na wallet
        $trokinService = new TrokinService($user);
        $trokinService->deposit(Award::UPDATE_PROFILE);

        return Redirect::route('profile.edit')->with('success', 'Perfil Atualizado!');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();
        Storage::delete($user->image);

        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
