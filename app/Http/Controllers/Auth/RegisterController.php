<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Log data yang dikirim
        Log::info('Registration attempt', $request->all());

        // Validasi data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:student,teacher'
        ]);

        // Log setelah validasi
        Log::info('Validation passed', $validated);

        try {
            // Buat user baru
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role']
            ]);

            // Log user created
            Log::info('User created successfully', ['user_id' => $user->id]);

            // Login user setelah register
            Auth::login($user);

            // Log login success
            Log::info('User logged in after registration', ['user_id' => $user->id]);

            // Redirect ke dashboard
            return redirect('/dashboard')->with('success', 'Registrasi berhasil! Selamat datang ' . $user->name);

        } catch (\Exception $e) {
            // Log error
            Log::error('Registration failed: ' . $e->getMessage());
            
            return back()->with('error', 'Registrasi gagal: ' . $e->getMessage());
        }
    }
}