@extends('auth.master')

@section('title', 'Neutrino | Nexus Digital DB - Confirmar contraseña')

@section('content')
<div class="card">
    <div class="card-body login-card-body">
        <p class="login-box-msg text-dark">
            Esta es un área segura de la aplicación. Por favor confirma tu contraseña antes de continuar.
        </p>

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            {{-- Password --}}
            <div class="input-group mb-3">
                <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
                <input type="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Contraseña" required autocomplete="current-password">
            </div>
            @error('password')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            {{-- Botón --}}
            <div class="row mb-3">
                <div class="col-12">
                    <br>
                    <button type="submit" class="form-control btn btn-dark btn-block">
                        Confirmar contraseña
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
