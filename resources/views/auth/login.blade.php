@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="auth-wrap">
    <h1>Masuk ke ChipiChapa</h1>
    <p class="sub">Login sebagai admin atau user</p>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('login.store') }}" novalidate>
                @csrf

                <div class="form-group {{ $errors->has('email') ? 'has-error' : '' }}">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@gmail.com" autofocus required>
                    @error('email') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                <div class="form-group {{ $errors->has('password') ? 'has-error' : '' }}">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                    @error('password') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label class="checkbox"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
                </div>

                <button type="submit" class="btn btn-block">Login</button>
            </form>
        </div>
    </div>

    <p class="auth-foot">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
</div>
@endsection
