<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $cred = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required']
        ]);

        if (! Auth::attempt($cred)) {
            throw ValidationException::withMessages([
                'email' => ['Credenciales inválidas.']
            ]);
        }

        $user  = $request->user();
        $token = $user->createToken('sigad-web')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type'   => 'bearer'
        ]);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();
        return response()->json(['message' => 'Sesión cerrada']);
    }

    public function refresh()
    {
        return response()->json(['message' => 'No aplica en Sanctum'], 400);
    }

    public function register(Request $request)
    {
        return response()->json(['message' => 'OK'], 201);
    }
}
