<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /** 🔹 Halaman Register */
    public function showRegister()
    {
        return view('users.account.register');
    }

    /** 🔹 Process Register */
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        // Buat user baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', // default role
        ]);

        // Auto-login setelah daftar
        Auth::login($user);

        return redirect()->route('home')->with('success', 'Registration successful! Welcome, ' . $user->name);
    }
    
    // 🔹 Halaman login
    public function showLogin()
    {
        // kalau sudah login, langsung arahkan sesuai role
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('users.account.login');
    }

    // 🔹 Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            // update last login
            // $user->update(['last_login_at' => now()]);
            User::where('id', Auth::id())->update(['last_login_at' => now()]);

            return $this->redirectByRole($user)
                ->with('success', 'Welcome back, ' . $user->name . '!');
        }

        return back()->with('error', 'Invalid email or password.')->onlyInput('email');
    }

    // 🔹 Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have logged out successfully.');
    }

    // 🔹 Fungsi redirect sesuai role
    private function redirectByRole($user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('home');
    }
}