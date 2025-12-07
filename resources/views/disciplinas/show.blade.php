@extends('disciplinas.layout')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">
            <i class="bi bi-book"></i> Detalhes da Disciplina
        </h2>
        <a href="{{ route('disciplinas.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left-circle"></i> Voltar
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title text-muted">Informações</h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>ID:</strong> {{ $disciplina->id }}</li>
                <li class="list-group-item"><strong>Código:</strong> {{ $disciplina->codigo }}</li>
                <li class="list-group-item"><strong>Nome:</strong> {{ $disciplina->nome }}</li>
                <li class="list-group-item"><strong>Carga Horária:</strong> {{ $disciplina->carga_horaria }} horas</li>
                <li class="list-group-item"><strong>Tipo:</strong> {{ $disciplina->tipo }}</li>
            </ul>
        </div>
    </div>
</div>
@endsection
