<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ErisUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('admin_user_id') || session()->has('company_id')) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.admin-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'USERNAME' => 'required|string',
            'PASS'     => 'required|string',
        ]);

        $user = ErisUser::where('USERNAME', $credentials['USERNAME'])->first();

        if (!$user) {
            return back()
                ->withErrors(['USERNAME' => 'Invalid admin username or password.'])
                ->onlyInput('USERNAME');
        }

        $storedHash = (string) $user->PASS;
        $plainPass  = $credentials['PASS'];
        $isBcrypt   = str_starts_with($storedHash, '$2y$') || str_starts_with($storedHash, '$2b$');

        $validPassword = $isBcrypt
            ? Hash::check($plainPass, $storedHash)
            : (hash_equals($storedHash, sha1($plainPass))
                || hash_equals($storedHash, md5($plainPass))
                || hash_equals($storedHash, $plainPass));

        if (!$validPassword) {
            return back()
                ->withErrors(['USERNAME' => 'Invalid admin username or password.'])
                ->onlyInput('USERNAME');
        }

        // Upgrade legacy non-bcrypt password to bcrypt on first login
        if (!$isBcrypt) {
            $user->PASS = Hash::make($plainPass);
            $user->save();
        }

        // Clear any active company session so roles never collide
        $request->session()->forget(['company_id', 'company_name']);

        session([
            'admin_user_id'   => $user->USERID,
            'admin_user_name' => $user->FULLNAME ?: $user->USERNAME,
            'admin_user_role' => $user->ROLE ?? 'Administrator',
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Welcome back, ' . ($user->FULLNAME ?: $user->USERNAME) . '!');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_user_id', 'admin_user_name', 'admin_user_role']);

        return redirect()->route('admin.login')->with('success', 'Admin signed out.');
    }
}