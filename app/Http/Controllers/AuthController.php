<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:100'],
            'email' => ['required','email','max:150','unique:users,email'],
            'password' => ['required','string','min:8','confirmed'],
        ], [
            'name.required' => 'Nama wajib diisi.', 'name.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.', 'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.', 'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.', 'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);
        $user = User::create(['name'=>$data['name'], 'email'=>$data['email'], 'password'=>Hash::make($data['password'])]);
        Auth::login($user); $request->session()->regenerate();
        return redirect()->route('dashboard');
    }
    public function login(Request $request)
    {
        $credentials = $request->validate(['email'=>['required','email'], 'password'=>['required','string']], ['email.required'=>'Email wajib diisi.','email.email'=>'Format email tidak valid.','password.required'=>'Kata sandi wajib diisi.']);
        if (!Auth::attempt($credentials, $request->boolean('ingat'))) {
            return back()->withErrors(['email'=>'Email atau kata sandi tidak sesuai.'])->onlyInput('email');
        }
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }
    public function logout(Request $request)
    {
        Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
