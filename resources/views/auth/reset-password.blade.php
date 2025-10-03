@extends('auth.master')

@section('title', 'Neutrino | Nexus Digital DB - Restablecer contraseña')

@section('content')
<div class="card">
    <div class="card-body login-card-body">
        <p class="login-box-msg text-dark">Establece una nueva contraseña</p>

        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <!-- Token de recuperación -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            {{-- Email --}}
            <div class="input-group mb-3">
                <div class="input-group-text"><span class="bi bi-envelope"></span></div>
                <input type="email"
                       name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="Correo electrónico"
                       value="{{ old('email', $request->email) }}"
                       required autofocus>
            </div>
            @error('email')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            {{-- Nueva contraseña --}}
            <div class="input-group mb-3">
                <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
                <input type="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Nueva contraseña"
                       required autocomplete="new-password">
            </div>
            @error('password')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            {{-- Confirmar contraseña --}}
            <div class="input-group mb-3">
                <div class="input-group-text"><span class="bi bi-lock"></span></div>
                <input type="password"
                       name="password_confirmation"
                       class="form-control @error('password_confirmation') is-invalid @enderror"
                       placeholder="Confirmar contraseña"
                       required autocomplete="new-password">
            </div>
            @error('password_confirmation')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            {{-- Botón --}}
            <div class="row mb-3">
                <div class="col-12">
                    <br>
                    <button type="submit" class="form-control btn btn-dark btn-block">
                        Restablecer contraseña
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
