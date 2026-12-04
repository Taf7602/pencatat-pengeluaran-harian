@extends('layouts.guest')
@section('title','Daftar') @section('heading','Mulai catat pengeluaran') @section('subheading','Buat akun gratis untuk mengelola keuangan harian.')
@section('content')
<form method="POST" action="{{ route('register.store') }}" class="form-stack">@csrf
<label class="field">Nama lengkap<input name="name" value="{{ old('name') }}" placeholder="Nama Anda" required autocomplete="name">@error('name')<small class="error">{{ $message }}</small>@enderror</label>
<label class="field">Email<input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autocomplete="email">@error('email')<small class="error">{{ $message }}</small>@enderror</label>
<label class="field">Kata sandi<input type="password" name="password" placeholder="Minimal 8 karakter" required autocomplete="new-password">@error('password')<small class="error">{{ $message }}</small>@enderror</label>
<label class="field">Ulangi kata sandi<input type="password" name="password_confirmation" placeholder="Ulangi kata sandi" required autocomplete="new-password"></label>
<button class="button button-primary button-full">Buat akun</button><p class="form-foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p></form>
@endsection
