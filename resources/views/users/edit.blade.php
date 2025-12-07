@extends('layout')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">
            <i class="bi bi-pencil-square"></i> Editar user
        </h2>
        <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left-circle"></i> Voltar
        </a>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Ups!</strong> Existem alguns problemas com os dados inseridos.
        <ul class="mt-2 mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
    </div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="codigo" class="form-label">Código:</label>
            <input type="text" name="codigo" value="{{$user->codigo}}" class="form-control" placeholder="Código da user">
        </div>

        <div class="mb-3">
            <label for="nome" class="form-label">Nome:</label>
            <input type="text" name="nome" value="{{$user->nome}}" class="form-control" placeholder="Nome da user">
        </div>

        <div class="mb-3">
            <label for="carga_horaria" class="form-label">Carga Horária:</label>
            <input type="number" name="carga_horaria" value="{{ $user->carga_horaria}}" class="form-control" placeholder="Horas">
        </div>

        <div class="mb-3">
            <label for="tipo" class="form-label">Tipo:</label>
            <select name="tipo" id="tipo" class="form-select">
                <option value="UFCD" {{ $user->tipo == 'UFCD' ? 'selected' : '' }}>UFCD</option>
                <option value="UC" {{ $user->tipo == 'UC' ? 'selected' : '' }}>UC</option>
            </select>
        </div>

        <div class="text-end">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Guardar Alterações
            </button>
        </div>
    </form>
</div>
@endsection