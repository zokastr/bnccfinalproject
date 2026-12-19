@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="auth-wrap">
    <h1>Daftar Akun</h1>
    <p class="sub">Buat akun user untuk mulai berbelanja</p>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('register.store') }}" novalidate>
                @csrf

                <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }}">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" minlength="3" maxlength="40" autofocus required>
                    <div class="hint">Minimal 3 huruf, maksimal 40 huruf.</div>
                    @error('name') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                <div class="form-group {{ $errors->has('email') ? 'has-error' : '' }}">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@gmail.com" required>
                    <div class="hint">Harus menggunakan @gmail.com.</div>
                    @error('email') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                <div class="form-group {{ $errors->has('password') ? 'has-error' : '' }}">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" minlength="6" maxlength="12" required>
                    <div class="hint">Minimal 6 huruf, maksimal 12 huruf.</div>
                    @error('password') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                <div class="form-group {{ $errors->has('phone') ? 'has-error' : '' }}">
                    <label for="phone">Nomor Handphone</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" inputmode="numeric" placeholder="08xxxxxxxxxx" maxlength="14" required>
                    <div class="hint">Harus diawali 08, hanya angka.</div>
                    @error('phone') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                <button type="submit" class="btn btn-block">Daftar</button>
            </form>
        </div>
    </div>

    <p class="auth-foot">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
</div>
@endsection
