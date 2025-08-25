@extends('layouts.dashboard')

@section('content')
<div class="container" style="max-width: 960px;">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <a href="{{ route('viagens.index') }}" class="text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="fa fa-arrow-left"></i><span>Voltar</span>
        </a>
        <div class="text-muted small">ID: #{{ $viagem->id }}</div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <div class="avatar-lg">{{ strtoupper(mb_substr($viagem->cliente?->nome ?? '?', 0, 1)) }}</div>
                <div>
                    <h5 class="card-title mb-0">{{ $viagem->cliente?->nome ?? '-' }}</h5>
                    <div class="text-muted small">{{ $viagem->origem }} → {{ $viagem->destino }}</div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('viagens.edit', $viagem) }}" class="btn btn-outline-secondary btn-sm"><i class="fa fa-pen me-1"></i>Editar</a>
                <form method="POST" action="{{ route('viagens.destroy', $viagem) }}" onsubmit="return confirm('Tem certeza que deseja excluir esta viagem?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash me-1"></i>Excluir</button>
                </form>
            </div>
        </div>
        <div class="card-body pt-0">
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <div class="data-item">
                        <div class="label">Partida</div>
                        <div class="value">{{ $viagem->data_partida->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="data-item">
                        <div class="label">Retorno</div>
                        <div class="value">{{ $viagem->data_retorno ? $viagem->data_retorno->format('d/m/Y H:i') : '-' }}</div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="data-item">
                        <div class="label">Status</div>
                        <div class="value"><span class="badge bg-{{ $viagem->statusBadgeClass() }}">{{ ucfirst($viagem->status) }}</span></div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="data-item">
                        <div class="label">Preço</div>
                        <div class="value">{{ $viagem->preco ? 'Kz '.number_format($viagem->preco, 2, ',', '.') : '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.avatar-lg{width:40px;height:40px;border-radius:50%;background:#e2e8f0;color:#334155;display:flex;align-items:center;justify-content:center;font-weight:800}
.data-item{background:#f8fafc;border:1px solid #eef2f7;border-radius:8px;padding:10px 12px}
.data-item .label{font-size:.8rem;color:#64748b;margin-bottom:2px;font-weight:600}
.data-item .value{font-size:1rem;color:#0f172a;font-weight:600}
</style>
@endpush
@endsection