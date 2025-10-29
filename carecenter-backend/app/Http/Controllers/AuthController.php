<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class AuthController extends Controller
{
    public function login(Request $r)
    {
        $r->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = Usuario::where('email', $r->email)->first();

        if (!$user || $user->password_hash !== $r->password) {
            return response()->json(['message' => 'Credenciales inválidas'], 401);
        }

        return response()->json($user, 200);
    }
}
