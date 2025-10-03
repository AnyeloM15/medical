@extends('auth.master')

@section('title', 'Neutrino | Nexus Digital DB - Recuperar contraseña')

@section('content')
<div class="card">
    <div class="card-body login-card-body">
        <p class="login-box-msg text-dark">
            ¿Olvidaste tu contraseña? No hay problema. Ingresa tu correo y te enviaremos un enlace para restablecerla.
        </p>

        @if (session('status'))
            <div class="alert alert-success text-sm">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            {{-- Email --}}
            <div class="input-group mb-3">
                <div class="input-group-text"><span class="bi bi-envelope"></span></div>
                <input type="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="Correo electrónico"
                       value="{{ old('email') }}" required autofocus>
            </div>
            @error('email')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            {{-- Botón --}}
            <div class="row mb-3">
                <div class="col-12">
                    <br>
                    <button type="submit" class="form-control btn btn-dark btn-block">
                        Enviar enlace de recuperación
                    </button>
                </div>
            </div>
        </form>

        <p class="mb-0 text-center">
            <a href="{{ route('login') }}" class="text-dark">Volver al login</a>
        </p>
    </div>
</div>
@endsection
