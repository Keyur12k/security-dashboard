<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class TokenController extends Controller
{
    public function generate(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!auth()->attempt($request->only('email', 'password'))) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        $user = auth()->user();
        $token = Str::random(64);
        
        $user->update([
            'api_token' => hash('sha256', $token),
        ]);

        return response()->json([
            'token' => $token,
            'user' => $user,
        ]);
    }

    public function revoke()
    {
        auth()->user()->update(['api_token' => null]);
        return response()->json(['message' => 'Token revoked']);
    }
}
