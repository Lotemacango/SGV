@extends('layouts.dashboard')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center gap-2 mb-3">
    <form method="get" class="d-flex gap-2">
        <input type="text" name="q" value="{{ $search }}" placeholder="Buscar cliente..." class="form-control" />
        <button class="btn btn-dark">Buscar</button>
    </form>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalNovoCliente">Novo Cliente</button>
    </div>

<div class="card">
    <div class="table-responsive table-responsive-md">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr class="table-light">
                    <th style="min-width: 220px;">Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th class="text-end" style="width: 120px;">Ações</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($clientes as $cliente)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar-sm">{{ strtoupper(mb_substr($cliente->nome, 0, 1)) }}</div>
                            <div class="d-flex flex-column">
                                <span class="fw-semibold">{{ $cliente->nome }}</span>
                                <small class="text-muted">{{ $cliente->documento ?: '—' }}</small>
                            </div>
                        </div>
                    </td>
                    <td>{{ $cliente->email }}</td>
                    <td>{{ $cliente->telefone }}</td>
                    <td class="text-end">
                        <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-sm btn-outline-secondary"><i class="fa fa-eye me-1"></i> Abrir</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">Nenhum cliente encontrado.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $clientes->links() }}</div>
@endsection

@push('styles')
<style>
.avatar-sm{width:32px;height:32px;border-radius:50%;background:#e2e8f0;color:#334155;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.9rem}
thead th{position:sticky;top:0;z-index:1}
</style>
@endpush

@push('modals')
<div class="modal fade" id="modalNovoCliente" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Novo Cliente</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="post" action="{{ route('clientes.store') }}">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nome</label>
            <input name="nome" class="form-control" required />
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" />
          </div>
          <div class="row g-2">
            <div class="col-12 col-md-6">
              <label class="form-label">Telefone</label>
              <input name="telefone" class="form-control" />
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label">Documento</label>
              <input name="documento" class="form-control" />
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
@endpush



