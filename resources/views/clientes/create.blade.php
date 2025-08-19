@extends('layouts.dashboard')

@section('content')
<form method="post" action="{{ route('clientes.store') }}" class="card mx-auto" style="max-width: 720px;">
    @csrf
    <div class="card-header fw-medium">Novo Cliente</div>

    <div class="card-body">
        <div class="mb-3">
            <label class="form-label">Nome</label>
            <input name="nome" class="form-control" required />
            @error('nome')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" />
            @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Telefone</label>
            <input name="telefone" class="form-control" />
            @error('telefone')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="mb-0">
            <label class="form-label">Documento</label>
            <input name="documento" class="form-control" />
            @error('documento')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="card-footer d-flex gap-2">
        <button class="btn btn-primary">Salvar</button>
        <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
@endsection



