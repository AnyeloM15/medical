@extends('layouts.app')
@section('title','Doctores')

@section('content')
<div class="content-wrapper">
  <div class="content-header"><div class="container-fluid">
    <h1 class="m-0">Doctores</h1>
  </div></div>
  <section class="content"><div class="container-fluid">
    <a href="{{ route('doctors.create') }}" class="btn btn-primary mb-3">Nuevo Doctor</a>
    <div class="card card-primary card-outline">
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead><tr><th>ID</th><th>Usuario</th><th>Cédula</th><th>Especialidad</th><th></th></tr></thead>
          <tbody>
            @forelse($doctors as $d)
              <tr>
                <td>{{ $d->id }}</td>
                <td>{{ $d->user?->name }}</td>
                <td>{{ $d->license_number }}</td>
                <td>{{ $d->specialty }}</td>
             <td class="text-end">
  <a href="{{ route('doctors.edit', $d->id) }}" class="btn btn-sm btn-secondary">Editar</a>

  <form action="{{ route('doctors.destroy', $d->id) }}"
        method="POST" class="d-inline"
        onsubmit="return confirm('¿Eliminar este doctor?');">
    @csrf
    @method('DELETE')
    <button class="btn btn-sm btn-outline-danger">Eliminar</button>
  </form>
</td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center p-4">Sin registros</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div></section>
</div>
@endsection
