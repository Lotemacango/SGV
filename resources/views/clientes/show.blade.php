@extends('layouts.dashboard')

@section('content')
<div class="container" style="max-width: 960px;">
    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">{{ $cliente->nome }}</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-outline-secondary btn-sm">Editar</a>
                <form method="post" action="{{ route('clientes.destroy', $cliente) }}" onsubmit="return confirm('Excluir este cliente?')">
                    @csrf
                    @method('delete')
                    <button class="btn btn-danger btn-sm">Excluir</button>
                </form>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-2 text-muted">
                <div class="col-12 col-md-6">Email: {{ $cliente->email ?: '-' }}</div>
                <div class="col-12 col-md-6">Telefone: {{ $cliente->telefone ?: '-' }}</div>
                <div class="col-12 col-md-6">Documento: {{ $cliente->documento ?: '-' }}</div>
                <div class="col-12 col-md-6">Viagens: {{ $cliente->viagens_count }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Viagens</h6>
            <a href="{{ route('viagens.create', ['cliente_id' => $cliente->id]) }}" class="btn btn-primary btn-sm">Nova Viagem</a>
        </div>
        <div class="card-body text-muted">
            Crie e gerencie viagens para este cliente a partir do módulo Viagens.
        </div>
    </div>
</div>
@endsection



