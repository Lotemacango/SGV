@extends('layouts.dashboard')

@section('content')
<div class="container" style="max-width: 960px;">
    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">{{ $cliente->nome }}</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#modalRelatorioCliente">Gerar Relatório</button>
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

@push('modals')
<div class="modal fade" id="modalRelatorioCliente" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Relatório de Viagens - {{ $cliente->nome }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="get" action="{{ route('relatorios.viagens') }}" target="_blank">
                <div class="modal-body">
                    <input type="hidden" name="cliente_id" value="{{ $cliente->id }}" />
                    <div class="row g-2 mb-2">
                        <div class="col">
                            <label class="form-label">De</label>
                            <input type="date" name="de" class="form-control" />
                        </div>
                        <div class="col">
                            <label class="form-label">Até</label>
                            <input type="date" name="ate" class="form-control" />
                        </div>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="ckPdfCliente" name="pdf" checked>
                        <label class="form-check-label" for="ckPdfCliente">Baixar em PDF</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fechar</button>
                    <button class="btn btn-dark">Gerar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endpush
@endsection



