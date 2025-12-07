@extends('layout')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">
            <i class="bi bi-book"></i> Detalhes dO utelizador
        </h2>
        <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left-circle"></i> Voltar
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title text-muted">Informações</h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>ID:</strong> {{ $user->id }}</li>
                <li class="list-group-item"><strong>nome:</strong> {{ $user->name }}</li>
                <li class="list-group-item"><strong>email:</strong> {{ $user->email }}</li>
                <li class="list-group-item"><strong>Cargo:</strong> {{ $user->role }} </li>
                
            </ul>
        </div>
    </div>
</div>
@endsection
