<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{  asset('dist/img/ico.png') }}" />

    {{-- CSS AdminLTE v3 (ajustado a tu carpeta si lo moviste local) --}}
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" />

    <style>
        .is-invalid { border-color: #dc3545; }
        .invalid-feedback { color: #dc3545; font-size: 0.875em; }
    </style>
</head>

<body class="hold-transition login-page">
{{-- Contenido de la página --}}
<div class="login-box">
    <div class="login-logo">
        <a href="#" class="text-white"><img src="{{ asset('dist/img/logo.png') }}" class="logo"></img>
        
    </div>
    @yield('content')
</div>

{{-- JS AdminLTE --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('dist/js/adminlte.js') }}"></script>
</body>
</html>
