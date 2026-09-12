<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function create()
    {
        return view('admin.auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $ok = Auth::guard('admin')->attempt(
            ['email' => $credentials['username'], 'password' => $credentials['password']],
            $request->boolean('remember')
        );

        if (! $ok || ! Auth::guard('admin')->user()?->is_admin) {
            Auth::guard('admin')->logout();

            return back()->withErrors([
                'username' => 'E-mail ou senha incorretos, ou a conta está desativada.',
            ])->onlyInput('username');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
