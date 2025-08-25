@extends('layouts.dashboard')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center gap-2 mb-3">
    <form method="get" class="d-flex gap-2">
        <input type="text" name="q" value="{{ $search }}" placeholder="Buscar por origem/destino..." class="form-control" />
        <select name="status" class="form-select" style="max-width: 220px;">
            <option value="">Todos status</option>
            @foreach ($statuses as $s)
                <option value="{{ $s }}" @selected($status === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button class="btn btn-dark">Filtrar</button>
    </form>
    <div class="d-flex gap-2">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalNovaViagem">Nova Viagem</button>
        <button class="btn btn-outline-dark" data-bs-toggle="modal" data-bs-target="#modalRelatorio">Gerar Relatório</button>
    </div>
</div>

<div class="card">
    <div class="table-responsive table-responsive-md">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr class="table-light">
                    <th style="min-width: 220px;">Cliente</th>
                    <th>Origem</th>
                    <th>Destino</th>
                    <th style="min-width: 150px;">Partida</th>
                    <th>Status</th>
                    <th class="text-end" style="min-width: 120px;">Preço</th>
                    <th class="text-end" style="width: 120px;">Ações</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($viagens as $viagem)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar-sm">{{ strtoupper(mb_substr($viagem->cliente?->nome ?? '?', 0, 1)) }}</div>
                            <div class="d-flex flex-column">
                                <span class="fw-semibold">{{ $viagem->cliente?->nome ?? '-' }}</span>
                                <small class="text-muted">#{{ $viagem->id }}</small>
                            </div>
                        </div>
                    </td>
                    <td>{{ $viagem->origem }}</td>
                    <td>{{ $viagem->destino }}</td>
                    <td>{{ $viagem->data_partida->format('d/m/Y H:i') }}</td>
                    <td><span class="badge bg-{{ $viagem->statusBadgeClass() }}">{{ ucfirst($viagem->status) }}</span></td>
                    <td class="text-end">{{ $viagem->preco ? 'Kz '.number_format($viagem->preco, 2, ',', '.') : '-' }}</td>
                    <td class="text-end">
                        <a href="{{ route('viagens.show', $viagem) }}" class="btn btn-sm btn-outline-secondary"><i class="fa fa-eye me-1"></i> Abrir</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Nenhuma viagem encontrada.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $viagens->links() }}</div>
@endsection

@push('modals')
<div class="modal fade" id="modalNovaViagem" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Nova Viagem</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="post" action="{{ route('viagens.store') }}">
        @csrf
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label class="form-label">Cliente</label>
              <select name="cliente_id" class="form-select">
                @foreach ($clientes as $c)
                  <option value="{{ $c->id }}">{{ $c->nome }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label">Status</label>
              <select name="status" class="form-select">
                @foreach ($statuses as $s)
                  <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label">Origem</label>
              <input name="origem" class="form-control" required />
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label">Destino</label>
              <input name="destino" class="form-control" required />
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label">Data de Partida</label>
              <input type="datetime-local" name="data_partida" class="form-control" required />
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label">Data de Retorno</label>
              <input type="datetime-local" name="data_retorno" class="form-control" />
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label">Preço (Kz)</label>
              <input type="number" step="0.01" name="preco" class="form-control" />
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
          <button class="btn btn-primary">Salvar</button>
        </div>
      </form>
    </div>
  </div>
  </div>

  <div class="modal fade" id="modalRelatorio" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Relatório de Viagens por Cliente</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form method="get" action="{{ route('relatorios.viagens') }}" target="_blank">
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Cliente</label>
              <select name="cliente_id" class="form-select" required>
                @foreach ($clientes as $c)
                  <option value="{{ $c->id }}">{{ $c->nome }}</option>
                @endforeach
              </select>
            </div>
            <div class="row g-2">
              <div class="col">
                <label class="form-label">De</label>
                <input type="date" name="de" class="form-control" />
              </div>
              <div class="col">
                <label class="form-label">Até</label>
                <input type="date" name="ate" class="form-control" />
              </div>
            </div>
            <div class="form-check mt-3">
              <input class="form-check-input" type="checkbox" value="1" id="ckPdf" name="pdf" checked>
              <label class="form-check-label" for="ckPdf">Baixar em PDF</label>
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

@push('styles')
<style>
.avatar-sm{width:32px;height:32px;border-radius:50%;background:#e2e8f0;color:#334155;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.9rem}
thead th{position:sticky;top:0;z-index:1}
</style>
@endpush



