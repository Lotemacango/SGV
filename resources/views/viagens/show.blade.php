@extends('layouts.dashboard')

@section('content')
<div class="container" style="max-width: 960px;">
    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Viagem de {{ $viagem->cliente?->nome ?? '-' }}</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('viagens.edit', $viagem) }}" class="btn btn-outline-secondary btn-sm">Editar</a>
                <form method="POST" action="{{ route('viagens.destroy', $viagem) }}" onsubmit="return confirm('Tem certeza que deseja excluir esta viagem?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
                </form>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-2 text-muted">
                <div class="col-12 col-md-6"><span class="text-dark">Origem:</span> {{ $viagem->origem }}</div>
                <div class="col-12 col-md-6"><span class="text-dark">Destino:</span> {{ $viagem->destino }}</div>
                <div class="col-12 col-md-6"><span class="text-dark">Partida:</span> {{ $viagem->data_partida->format('d/m/Y H:i') }}</div>
                <div class="col-12 col-md-6"><span class="text-dark">Retorno:</span> {{ $viagem->data_retorno ? $viagem->data_retorno->format('d/m/Y H:i') : '-' }}</div>
                <div class="col-12 col-md-6"><span class="text-dark">Status:</span> <span class="badge bg-{{ $viagem->statusBadgeClass() }}">{{ ucfirst($viagem->status) }}</span></div>
                <div class="col-12 col-md-6"><span class="text-dark">Preço:</span> {{ $viagem->preco ? 'Kz '.number_format($viagem->preco, 2, ',', '.') : '-' }}</div>
            </div>
        </div>
    </div>

    <a href="{{ route('viagens.index') }}" class="btn btn-link p-0 mb-3">Voltar</a>
</div>
@endsection