<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class PassportController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'role' => 'required',
            'password' => 'required|min:8',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => bcrypt($request->password),
        ]);

        $token = $user->createToken('MOHAlARVAEL')->accessToken;

        return response()->json(['token' => $token], 200);
    }

  public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (!Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
        return response()->json(['message' => 'Email ou mot de passe incorrect'], 401);
    }

    $user = Auth::user();
    $token = $user->createToken('Personal Access Token')->accessToken;

    return response()->json([
          'token' => $token,
        'access_token' => $token,
        'token_type' => 'Bearer',
        'user' => $user
    ]);
}


    public function userinfo()
    {
        return response()->json(['user' => Auth::user()]);
    }
}
