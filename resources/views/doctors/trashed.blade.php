@extends('layouts.app')
@section('title','Doctores eliminados')

@section('content')
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid"><h1 class="m-0">Doctores eliminados</h1></div>
  </div>
  <section class="content">
    <div class="container-fluid">
      <div class="card card-primary card-outline">
        <div class="card-body p-0">
          <table class="table mb-0">
            <thead><tr><th>ID</th><th>Cédula</th><th>Eliminado</th><th class="text-end">Acciones</th></tr></thead>
            <tbody>
              @forelse($doctors as $d)
                <tr>
                  <td>{{ $d->id }}</td>
                  <td>{{ $d->license_number }}</td>
                  <td>{{ $d->deleted_at }}</td>
                  <td class="text-end">
                    <form action="{{ route('doctors.restore', $d->id) }}" method="POST" class="d-inline">
                      @csrf @method('PATCH')
                      <button class="btn btn-sm btn-success">Restaurar</button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr><td colspan="4" class="text-center p-4">Sin registros</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
