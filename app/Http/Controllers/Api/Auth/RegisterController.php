<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        $validated = Validator::make(
            $request->all(),
            [
                'name' => 'string',
                'email' => 'string|email|unique:users,email',
                'password' => 'string|min:6',
                'device_name' => 'required',
            ],
            [
                'required' => 'O campo :attribute é obrigatório',
                'unique' => 'O campo :attribute já esta sendo usado'
            ],
            [
                'user.name' => 'nome',
                'user.email' => 'email',
                'user.password' => 'senha',
                'user.device_name' => 'dispositivo',
            ]
        );

        if ($validated->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validated->errors(),
                'message' => "Dados inválidos"
            ], 400);
        }

        try {
            $data = $request->all();
            $data['password'] = bcrypt($request->password);

            $user = User::create($data);
            $user->balance()->firstOrCreate([]);

            $response = [
                'success' => true,
                'data' => [
                    'token' => $user->createToken($request->device_name)->plainTextToken,
                ],
                'message' => 'Conta criada com sucesso'
            ];

            return response()->json($response, 200);
        } catch (Exception $e) {

            $response = [
                'success' => false,
                'data' => '',
                'message' => 'nao foi possivel criar conta,tente mais tarde: ' . $e->getMessage(),
            ];

            return response()->json($response, 200);
        }
    }
}
