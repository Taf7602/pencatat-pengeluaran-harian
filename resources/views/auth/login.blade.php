@extends('layouts.guest')
@section('title','Masuk') @section('heading','Selamat datang kembali') @section('subheading','Masuk untuk melihat catatan keuangan Anda.')
@section('content')
<form method="POST" action="{{ route('login.store') }}" class="form-stack">@csrf
<label class="field">Email<input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus autocomplete="email">@error('email')<small class="error">{{ $message }}</small>@enderror</label>
<label class="field">Kata sandi<input type="password" name="password" placeholder="Masukkan kata sandi" required autocomplete="current-password">@error('password')<small class="error">{{ $message }}</small>@enderror</label>
<label class="remember"><input type="checkbox" name="ingat" value="1"> Ingat saya</label><button class="button button-primary button-full">Masuk</button>
<p class="form-foot">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p></form>
@endsection
