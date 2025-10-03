@extends('layouts.app')
@section('title','Nuevo Paciente')
@section('content')
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1 class="m-0">Nuevo Paciente</h1>
      <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">Volver</a>
    </div>
  </div>
  <section class="content">
    <div class="container-fluid">
     
      <div class="card card-primary card-outline">
        <form method="POST" action="{{ route('patients.store') }}" class="card-body">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nombre</label>
              <input name="first_name" value="{{ old('first_name') }}" class="form-control @error('first_name') is-invalid @enderror" required>
              @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Apellidos</label>
              <input name="last_name" value="{{ old('last_name') }}" class="form-control @error('last_name') is-invalid @enderror" required>
              @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Fecha Nac.</label>
              <input type="date" name="dob" value="{{ old('dob') }}" class="form-control @error('dob') is-invalid @enderror">
              @error('dob')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Sexo</label>
              <select name="sex" class="form-select @error('sex') is-invalid @enderror">
                <option value="">—</option>
                <option value="M" @selected(old('sex')==='M')>M</option>
                <option value="F" @selected(old('sex')==='F')>F</option>
                <option value="O" @selected(old('sex')==='O')>Otro</option>
              </select>
              @error('sex')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">CURP</label>
              <input name="curp" value="{{ old('curp') }}" class="form-control @error('curp') is-invalid @enderror">
              @error('curp')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror">
              @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Teléfono</label>
              <input name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror">
              @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
              <label class="form-label">Dirección</label>
              <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror">{{ old('address') }}</textarea>
              @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          </div>
          <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary">Guardar</button>
            <a href="{{ route('patients.index') }}" class="btn btn-link">Cancelar</a>
          </div>
        </form>
      </div>
    </div>
  </section>
</div>
@endsection
