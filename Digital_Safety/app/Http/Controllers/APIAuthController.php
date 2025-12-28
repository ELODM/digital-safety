<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class APIAuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['Fail' => 'Identifiants incorrects'], 401);
        }

        $user = Auth::user();

        if ($user->role !== 'U') {
            return response()->json(['Fail' => 'Rôle non autorisé'], 403);
        }

        $token = $user->createToken('mobile-token')->accessToken;

        return response()->json([
            'access_token' => $token,
            'user' => $user
        ]);
    }

    public function userinfo(Request $request)
    {
        return response()->json([
            'user' => $request->user()
        ]);
    }
}
