@extends('layouts.app')
@section('title','Editar Doctor')

@section('content')
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid"><h1 class="m-0">Editar Doctor</h1></div>
  </div>

  <section class="content">
    <div class="container-fluid">


      <div class="card card-primary card-outline">
        <form method="POST" action="{{ route('doctors.update', $doctor->id) }}" class="card-body">
          @csrf @method('PUT')

          <div class="mb-3">
            <label class="form-label">Cédula</label>
            <input type="text" name="license_number"
                   value="{{ old('license_number', $doctor->license_number) }}"
                   class="form-control @error('license_number') is-invalid @enderror" required>
            @error('license_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Especialidad</label>
            <input type="text" name="specialty"
                   value="{{ old('specialty', $doctor->specialty) }}"
                   class="form-control @error('specialty') is-invalid @enderror">
            @error('specialty')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="phone"
                   value="{{ old('phone', $doctor->phone) }}"
                   class="form-control @error('phone') is-invalid @enderror">
            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Notas</label>
            <textarea name="notes" rows="3"
                      class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $doctor->notes) }}</textarea>
            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <button class="btn btn-primary">Guardar cambios</button>
          <a href="{{ route('doctors.index') }}" class="btn btn-link">Cancelar</a>
        </form>
      </div>
    </div>
  </section>
</div>
@endsection
