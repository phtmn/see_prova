<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'email'     => 'required',
            'password'  => 'required',
            'device_name' => 'required'
        ], [
            'required' => "O campo :attribute é obrigatório"
        ]);

        if ($validated->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validated->errors(),
                'message' => "dados inválidos"
            ], 400);
        }

        $user = User::where('email', $request->email)
            ->where('type', '=', 'USER')
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'data' => '',
                'message' => 'usuário ou senha inválidos.'
            ], 400);
        }

        $token = $user->createToken($request->device_name)->plainTextToken;

        return response()->json([
            'success' => true,
            'data' => [
                'token' => $token
            ]
        ], 202);
    }

    public function user(Request $request)
    {
        $user = $request->user();
        return new userResource($user);
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        $user->tokens()->delete();
        return response()->json([], 204);
    }
}
