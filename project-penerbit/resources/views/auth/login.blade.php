
@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container">
    <h1>Login Sistem Penerbit</h1>

    @if ($errors->any())
        <div class="alert">
            Email atau password salah.
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div>
            <label>Email</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
            >
        </div>

        <div>
            <label>Password</label>
            <input
                type="password"
                name="password"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary">
            Login
        </button>
    </form>
</div>
@endsection
