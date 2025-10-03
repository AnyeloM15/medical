@extends('auth.master')
@section('title', 'Neutrino | Nexus Digital DB - Iniciar sesión')
@section('content')
<div class="card">
    <div class="card-body login-card-body">
        <p class="login-box-msg text-dark">Inicia sesión para continuar</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="input-group mb-3">
                <div class="input-group-text"><span class="bi bi-envelope"></span></div>
                <input type="email" name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="Correo electrónico" value="{{ old('email') }}"  autofocus>
                
            </div>
            @error('email')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            <div class="input-group mb-3">
                <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
                <input type="password" name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Contraseña">
                
            </div>
            @error('password')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            <div class="row mb-3">
                <div class="col-8">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label text-dark" for="remember">
                            Recuérdame
                        </label>
                    </div>
                </div>
                <div class="col-12">
                    <br>
                    <button type="submit" class="form-control btn btn-dark btn-block">Entrar</button>
                </div>
            </div>
        </form>

        
        <div class="text-center">
            <p class="mb-1"><a href="{{ route('password.request') }}"  class="text-dark">¿Olvidaste tu contraseña?</a></p>
            <p class="mb-0"><a href="{{ route('register') }}" class="text-center text-dark">Registrar nueva cuenta</a></p>
        </div>
    </div>
</div>
@endsection
