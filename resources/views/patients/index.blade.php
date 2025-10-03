@extends('layouts.app')
@section('title','Pacientes')

@section('content')
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1 class="m-0">Pacientes</h1>
      <a href="{{ route('patients.create') }}" class="btn btn-primary">Nuevo Paciente</a>
    </div>
  </div>
  <section class="content">
    <div class="container-fluid">
      <div class="card card-primary card-outline">
        <div class="card-body p-0">
          <table class="table table-hover mb-0">
            <thead><tr>
              <th>ID</th><th>Nombre</th><th>Email</th><th>Teléfono</th>
              <th class="text-end" style="width:220px">Acciones</th>
            </tr></thead>
            <tbody>
              @forelse($patients as $p)
                <tr>
                  <td>{{ $p->id }}</td>
                  <td>{{ $p->full_name }}</td>
                  <td>{{ $p->email }}</td>
                  <td>{{ $p->phone }}</td>
                  <td class="text-end">
                    <a href="{{ route('patients.edit',$p->id) }}" class="btn btn-sm btn-secondary">Editar</a>
                    <form action="{{ route('patients.destroy',$p->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('¿Eliminar este paciente?');">
                      @csrf @method('DELETE')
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
        <div class="card-footer">{{ $patients->links() }}</div>
      </div>
    </div>
  </section>
</div>
@endsection
