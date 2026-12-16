@extends('layouts.auth')
@section('title', 'Login')
@section('content')
@if (session('status'))
    <div class="alert alert-success" role="status">{{ session('status') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger" role="alert"><x-icon name="alert" /><div>{{ $errors->first() }}</div></div>
@endif
<form method="POST" action="{{ route('login.attempt') }}" data-loading-form>
    @csrf
    <div class="field">
        <label class="field-label" for="email">Email</label>
        <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus placeholder="nama@unud.ac.id">
    </div>
    <div class="field">
        <label class="field-label" for="password">Kata sandi</label>
        <div class="pw-wrap">
            <input class="input" id="password" name="password" type="password" autocomplete="current-password" required>
            <button type="button" class="pw-toggle" data-pw-toggle aria-label="Tampilkan kata sandi"><x-icon name="eye" /></button>
        </div>
    </div>
    <label class="check" style="margin-bottom:1.2rem"><input type="checkbox" name="remember" value="1"> Ingat saya di perangkat ini</label>
    <button class="btn btn-primary btn-block" style="padding:.75rem"><span>Masuk</span></button>
</form>
@endsection
