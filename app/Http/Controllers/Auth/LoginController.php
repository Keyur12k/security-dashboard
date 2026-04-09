<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view("auth.login");
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            "email" => "required|email",
            "password" => "required|string|min:8|max:20",
        ]);

        $user = User::where("email", $request->email)->first();

        if ($user && Auth::attempt($credentials, $request->filled("remember"))) {
            $request->session()->regenerate();
            
            $authUser = Auth::user();
            
            if ($authUser->status !== 'active') {
                Auth::logout();
                $request->session()->forget('api_token');
                return back()->withErrors([
                    "email" => "Your account is " . $authUser->status . ". Please contact administrator.",
                ])->withInput();
            }
            
            $token = Str::random(64);
            $authUser->api_token = hash('sha256', $token);
            $authUser->save();
            $request->session()->put('api_token', $token);

            AuditLog::create([
                "user_id" => $authUser->id,
                "auditable_type" => User::class,
                "auditable_id" => $authUser->id,
                "action" => "login",
                "new_values" => ["email" => $authUser->email, "role" => $authUser->getRoleNames()->first()],
                "ip_address" => $request->ip(),
                "user_agent" => $request->userAgent(),
            ]);
            
            return redirect()->intended(route("dashboard"));
        }

        if ($user) {
            AuditLog::create([
                "user_id" => $user->id,
                "auditable_type" => User::class,
                "auditable_id" => $user->id,
                "action" => "login_failed",
                "old_values" => ["email" => $user->email],
                "new_values" => ["reason" => "Invalid password"],
                "ip_address" => $request->ip(),
                "user_agent" => $request->userAgent(),
            ]);
        }

        return back()->withErrors([
            "email" => "The provided credentials do not match our records.",
        ])->withInput();
    }

    public function logout(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            AuditLog::create([
                "user_id" => $user->id,
                "auditable_type" => User::class,
                "auditable_id" => $user->id,
                "action" => "logout",
                "new_values" => ["email" => $user->email],
                "ip_address" => $request->ip(),
                "user_agent" => $request->userAgent(),
            ]);
        }

        Auth::logout();
        $request->session()->forget('api_token');
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route("login");
    }
}
