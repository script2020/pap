@extends('disciplinas.layout')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">Lista de Disciplinas</h2>
        <a href="{{ route('disciplinas.create') }}" class="btn btn-success btn-sm shadow">
            <i class="bi bi-plus-circle"></i> Adicionar Disciplina
        </a>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover table-striped table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Código</th>
                    <th>Nome</th>
                    <th>Carga Horária</th>
                    <th>Tipo</th>
                    <th style="width: 220px;">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($disciplinas as $disciplina)
                <tr>
                    <td>{{ $disciplina->id }}</td>
                    <td>{{ $disciplina->codigo }}</td>
                    <td>{{ $disciplina->nome }}</td>
                    <td>{{ $disciplina->carga_horaria }}</td>
                    <td>{{ $disciplina->tipo }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('disciplinas.show', $disciplina->id) }}" class="btn btn-outline-info btn-sm">
                                <i class="bi bi-eye"></i> Ver
                            </a>
                            <a href="{{ route('disciplinas.edit', $disciplina->id) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-pencil"></i> Editar
                            </a>
                            <form action="{{ route('disciplinas.destroy', $disciplina->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja eliminar esta disciplina?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-trash"></i> Eliminar
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $disciplinas->links() }}
    </div>
</div>
@endsection
