@extends('auth.master')

@section('title', 'Neutrino | Nexus Digital DB - Registro')

@section('content')
<div class="card">
    <div class="card-body login-card-body">
        <p class="login-box-msg">Regístrate para crear una cuenta</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- Nombre --}}
            <div class="input-group mb-3">
                <div class="input-group-text"><span class="bi bi-person"></span></div>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" placeholder="Nombre completo"  autofocus>
            </div>
            @error('name')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            {{-- Email --}}
            <div class="input-group mb-3">
                <div class="input-group-text"><span class="bi bi-envelope"></span></div>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" placeholder="Correo electrónico" >
            </div>
            @error('email')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            {{-- Contraseña --}}
            <div class="input-group mb-3">
                <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                       placeholder="Contraseña" >
            </div>
            @error('password')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            {{-- Confirmar contraseña --}}
            <div class="input-group mb-3">
                <div class="input-group-text"><span class="bi bi-lock"></span></div>
                <input type="password" name="password_confirmation" class="form-control"
                       placeholder="Confirmar contraseña" >
            </div>
            @error('password_confirmation')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            {{-- Botón --}}
            <div class="d-grid gap-2 mb-3">
                <button type="submit" class="btn btn-dark btn-block">
                    Registrarse
                </button>
            </div>

            <p class="mb-0 text-center">
                <a href="{{ route('login') }}" class="text-dark">¿Ya tienes cuenta? Inicia sesión</a>
            </p>
        </form>
    </div>
</div>

@endsection
