<!doctype html>
<html lang="es">
   {{-- ===================== HEAD ===================== --}}
   <head>
      <meta charset="utf-8" />
      <title>
         @hasSection('title')
         @yield('title') – Neutrino | Nexus Digital DB
         @else
         Neutrino | Nexus Digital DB – Panel
         @endif
      </title>
      {{-- Accesibilidad / color schemes --}}
      <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=yes" />
      <meta name="color-scheme" content="light dark" />
      <meta name="theme-color" content="#000000" media="(prefers-color-scheme: light)" />
      <meta name="theme-color" content="#111827" media="(prefers-color-scheme: dark)" />
      {{-- App / Seguridad --}}
      <meta name="csrf-token" content="{{ csrf_token() }}">
      <meta name="application-name" content="Neutrino | Nexus Digital DB" />
      {{-- SEO --}}
      <meta name="title" content="@yield('title','Panel') – Neutrino | Nexus Digital DB" />
      <meta name="author" content="Neutrino | Nexus Digital DB" />
      <meta name="description" content="@yield('meta_description','Dashboard del certamen Neutrino | Nexus Digital DB: nominaciones, revisión y gestión.')" />
      <meta name="keywords" content="Neutrino | Nexus Digital DB, turismo, nominaciones, dashboard, certamen" />
      <link rel="canonical" href="{{ url()->current() }}" />
      {{-- Open Graph / Social --}}
      <meta property="og:site_name" content="Neutrino | Nexus Digital DB" />
      <meta property="og:type" content="website" />
      <meta property="og:url" content="{{ url()->current() }}" />
      <meta property="og:title" content="@yield('title','Panel') – Neutrino | Nexus Digital DB" />
      <meta property="og:description" content="@yield('meta_description','Dashboard del certamen Neutrino | Nexus Digital DB.')" />
      <meta property="og:image" content="{{ asset('img/og-dashboard.jpg') }}" />
      <meta name="twitter:card" content="summary_large_image" />
      <meta name="twitter:title" content="@yield('title','Panel') – Neutrino | Nexus Digital DB" />
      <meta name="twitter:description" content="@yield('meta_description','Dashboard del certamen Neutrino | Nexus Digital DB.')" />
      <meta name="twitter:image" content="{{ asset('img/og-dashboard.jpg') }}" />
      {{-- Favicons --}}
      <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
      <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
      <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
      {{-- Fuentes --}}
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
      <link rel="preload" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" as="style" />
      <link
         rel="stylesheet"
         href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
         media="print" onload="this.media='all'"
         integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
         crossorigin="anonymous"
         />
      {{-- Bootstrap Icons / OverlayScrollbars (CDN) --}}
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
      {{-- AdminLTE CSS desde /public/dist --}}
      <link rel="preload" href="{{ asset('dist/css/adminlte.css') }}?v={{time()}}" as="style" />
      <link rel="stylesheet" href="{{ asset('dist/css/adminlte.css') }}?v={{time()}}" />
      {{-- Logo como favicon adicional --}}
      <link rel="icon" type="image/png" href="{{ asset('dist/img/ico.png') }}" />
      {{-- Tus assets (Vite) --}}
      @vite(['resources/css/app.css', 'resources/js/app.js'])
      {{-- AdminLTE Font Awesome --}}
      <link rel="preload" href="{{ asset('dist/css/all.min.css') }}" as="style" />
      {{-- Hooks de estilos por página --}}
      @stack('styles')
      @yield('styles')
   </head>
   {{-- ===================== BODY ===================== --}}
   <body class="layout-fixed fixed-header fixed-footer sidebar-expand-lg sidebar-open bg-body-tertiary">
      <div class="app-wrapper">
        {{-- ===================== NAVBAR ===================== --}}
@php
  // Grupos abiertos/activos según ruta actual
  $clinicOpen  = request()->routeIs('doctors.*') || request()->routeIs('patients.*') || request()->routeIs('appointments.*');
  $trashOpen   = request()->routeIs('doctors.trashed') || request()->routeIs('patients.trashed') || request()->routeIs('appointments.trashed');

  // Items activos
  $doctorsActive      = request()->routeIs('doctors.*');
  $patientsActive     = request()->routeIs('patients.*');
  $appointmentsActive = request()->routeIs('appointments.*');

  $doctorsTrashActive      = request()->routeIs('doctors.trashed');
  $patientsTrashActive     = request()->routeIs('patients.trashed');
  $appointmentsTrashActive = request()->routeIs('appointments.trashed');
@endphp

<nav class="app-header navbar navbar-expand bg-body">
  <div class="container-fluid">
    {{-- Left --}}
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Abrir menú lateral">
          <i class="bi bi-list"></i>
        </a>
      </li>
    </ul>

    {{-- Right --}}
    <ul class="navbar-nav ms-auto align-items-center">
      {{-- Búsqueda --}}
      <li class="nav-item">
        <a class="nav-link" data-widget="navbar-search" href="#" role="button" aria-label="Buscar">
          <i class="bi bi-search"></i>
        </a>
        <div class="navbar-search-block d-none">
          <form class="form-inline" method="GET" action="#">
            <div class="input-group">
              <input class="form-control" type="search" placeholder="Buscar…" aria-label="Buscar">
              <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
              <button class="btn btn-default" type="button" data-widget="navbar-search"><i class="bi bi-x-lg"></i></button>
            </div>
          </form>
        </div>
      </li>

      {{-- Fullscreen --}}
      <li class="nav-item">
        <a class="nav-link" href="#" data-lte-toggle="fullscreen" aria-label="Pantalla completa">
          <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
          <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display:none"></i>
        </a>
      </li>

      {{-- Usuario --}}
      <li class="nav-item dropdown user-menu">
        @auth
          <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
            <img
              src="{{ auth()->user()->profile_photo_url ?? asset('dist/assets/img/user2-160x160.jpg') }}"
              class="user-image rounded-circle shadow me-2" alt="Avatar" />
            <span class="d-none d-md-inline">{{ \Illuminate\Support\Str::limit(auth()->user()->name, 22) }}</span>
          </a>
          <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
            <li class="user-header text-bg-primary">
              <img src="{{ auth()->user()->profile_photo_url ?? asset('dist/assets/img/user2-160x160.jpg') }}"
                   class="rounded-circle shadow" alt="Avatar" />
              <p class="mb-0">
                {{ auth()->user()->name }}
                @if(auth()->user()->created_at)
                  <small class="d-block">Miembro desde {{ auth()->user()->created_at->format('M Y') }}</small>
                @endif
              </p>
            </li>
            <li class="user-body">
              <div class="row">
                <div class="col-6 text-center"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="col-6 text-center"><a href="{{ route('profile.edit') }}">Perfil</a></div>
              </div>
            </li>
            <li class="user-footer">
              <a href="{{ route('profile.edit') }}" class="btn btn-default btn-flat">Perfil</a>
              <form method="POST" action="{{ route('logout') }}" class="d-inline float-end">
                @csrf
                <button type="submit" class="btn btn-default btn-flat">Salir</button>
              </form>
            </li>
          </ul>
        @else
          <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-label="Usuario">
            <i class="bi bi-person-circle fs-5"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="{{ route('login') }}">Iniciar sesión</a></li>
            <li><a class="dropdown-item" href="{{ route('register') }}">Registrarse</a></li>
          </ul>
        @endauth
      </li>
    </ul>
  </div>
</nav>

{{-- ===================== SIDEBAR ===================== --}}
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  {{-- Brand --}}
  <div class="sidebar-brand">
    <a href="{{ route('dashboard') }}" class="brand-link">
      <img src="{{ asset('dist/img/logo2.png') }}" alt="Logo" class="brand-image opacity-75" />
      <small class="brand-text fw-light">Gestión Médica</small>
    </a>
  </div>

  {{-- Menu --}}
  <div class="sidebar-wrapper">
    <nav class="mt-2">
      <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" aria-label="Main navigation" id="navigation">

        {{-- Dashboard --}}
        <li class="nav-item">
          <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="nav-icon bi bi-speedometer"></i>
            <p>Dashboard</p>
          </a>
        </li>

        {{-- Clínica (Doctores, Pacientes, Citas) --}}
        <li class="nav-item has-treeview {{ $clinicOpen ? 'menu-open' : '' }}">
          <a href="#" class="nav-link {{ $clinicOpen ? 'active' : '' }}">
            <i class="nav-icon bi bi-hospital"></i>
            <p>
              Clínica
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview" style="{{ $clinicOpen ? 'display:block;' : '' }}">
            <li class="nav-item">
              <a href="{{ route('doctors.index') }}" class="nav-link {{ $doctorsActive ? 'active' : '' }}">
                <i class="nav-icon bi bi-person-badge"></i>
                <p>Doctores</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('patients.index') }}" class="nav-link {{ $patientsActive ? 'active' : '' }}">
                <i class="nav-icon bi bi-people"></i>
                <p>Pacientes</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('appointments.index') }}" class="nav-link {{ $appointmentsActive ? 'active' : '' }}">
                <i class="nav-icon bi bi-calendar-check"></i>
                <p>Citas</p>
              </a>
            </li>
          </ul>
        </li>

        {{-- Papeleas / Restauración --}}
        <li class="nav-item has-treeview {{ $trashOpen ? 'menu-open' : '' }}">
          <a href="#" class="nav-link {{ $trashOpen ? 'active' : '' }}">
            <i class="nav-icon bi bi-trash"></i>
            <p>
              Papelera
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview" style="{{ $trashOpen ? 'display:block;' : '' }}">
            <li class="nav-item">
              <a href="{{ route('doctors.trashed') }}" class="nav-link {{ $doctorsTrashActive ? 'active' : '' }}">
                <i class="nav-icon bi bi-person-dash"></i>
                <p>Doctores eliminados</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('patients.trashed') }}" class="nav-link {{ $patientsTrashActive ? 'active' : '' }}">
                <i class="nav-icon bi bi-people-fill"></i>
                <p>Pacientes eliminados</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('appointments.trashed') }}" class="nav-link {{ $appointmentsTrashActive ? 'active' : '' }}">
                <i class="nav-icon bi bi-calendar-x"></i>
                <p>Citas eliminadas</p>
              </a>
            </li>
          </ul>
        </li>

      </ul>
    </nav>
  </div>
</aside>

         {{-- ===================== MAIN ===================== --}}
         <main class="app-main">
            {{-- ALERTA DE ERRORES DE VALIDACIÓN --}}
@if ($errors->any())
  <div class="alert alert-danger alert-dismissible fade show">
    <strong>Corrige los siguientes campos:</strong>
    <ul class="mb-0 mt-2">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

{{-- MENSAJE DE ÉXITO (flash) --}}
@if (session('ok'))
  <div class="alert alert-success alert-dismissible fade show">
    {{ session('ok') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

            @yield('content')
         </main>
         {{-- ===================== FOOTER ===================== --}}
         <footer class="app-footer py-3">
            <div class="float-end d-none d-sm-inline">
               Distributed by
               <a href="nexusdigitaldb.com" target="_blank" rel="noopener" class="text-decoration-none">
               Nexus Digital DB
               </a>
            </div>
            <strong>&copy; {{ now()->year }} Neutrino | Nexus Digital DB.</strong>
            All rights reserved.
            Powered with <i class="bi bi-heart-fill text-danger"></i> by
            <a href="https://nexusdigitaldb.com" target="_blank" rel="noopener" class="text-decoration-none">Nexus Digital DB</a>
         </footer>
      </div>
      {{-- ===================== SCRIPTS ===================== --}}
      <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
      <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
      <script src="{{ asset('dist/js/adminlte.js') }}"></script>
      {{-- OverlayScrollbars config --}}
      <script>
         const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
         const Default = { scrollbarTheme: 'os-theme-light', scrollbarAutoHide: 'leave', scrollbarClickScroll: true };
         document.addEventListener('DOMContentLoaded', () => {
           const sw = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
           if (sw && OverlayScrollbarsGlobal?.OverlayScrollbars) {
             OverlayScrollbarsGlobal.OverlayScrollbars(sw, { scrollbars: Default });
           }
         });
      </script>
      {{-- Hooks de scripts por página --}}
      @stack('scripts')
      @yield('scripts')
   </body>
</html>