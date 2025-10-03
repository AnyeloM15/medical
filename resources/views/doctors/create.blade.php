@extends('layouts.app')
@section('title','Nuevo Doctor')
@section('content')
<div class="content-wrapper">
  <div class="content-header"><div class="container-fluid"><h1 class="m-0">Nuevo Doctor</h1></div></div>
  <section class="content"><div class="container-fluid">
    <div class="card card-primary card-outline">
     <form method="POST" action="{{ route('doctors.store') }}" class="card-body">
  @csrf

  <div class="mb-3">
    <label class="form-label">Usuario (ID)</label>
    <input type="number" name="user_id"
           value="{{ old('user_id') }}"
           class="form-control @error('user_id') is-invalid @enderror"
           required>
    @error('user_id')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="mb-3">
    <label class="form-label">Cédula</label>
    <input type="text" name="license_number"
           value="{{ old('license_number') }}"
           class="form-control @error('license_number') is-invalid @enderror"
           required>
    @error('license_number')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="mb-3">
    <label class="form-label">Especialidad</label>
    <input type="text" name="specialty"
           value="{{ old('specialty') }}"
           class="form-control @error('specialty') is-invalid @enderror">
    @error('specialty')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="mb-3">
    <label class="form-label">Teléfono</label>
    <input type="text" name="phone"
           value="{{ old('phone') }}"
           class="form-control @error('phone') is-invalid @enderror">
    @error('phone')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="mb-3">
    <label class="form-label">Notas</label>
    <textarea name="notes" rows="3"
              class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
    @error('notes')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <button class="btn btn-primary">Guardar</button>
  <a href="{{ route('doctors.index') }}" class="btn btn-link">Cancelar</a>
</form>

    </div>
  </div></section>
</div>
@endsection
