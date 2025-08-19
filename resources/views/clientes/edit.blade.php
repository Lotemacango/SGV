@extends('layouts.dashboard')

@section('content')
<form method="post" action="{{ route('clientes.update', $cliente) }}" class="card mx-auto" style="max-width: 720px;">
    @csrf
    @method('put')
    <div class="card-header fw-medium">Editar Cliente</div>

    <div class="card-body">
        <div class="mb-3">
            <label class="form-label">Nome</label>
            <input name="nome" value="{{ old('nome', $cliente->nome) }}" class="form-control" required />
            @error('nome')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" value="{{ old('email', $cliente->email) }}" class="form-control" />
            @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Telefone</label>
            <input name="telefone" value="{{ old('telefone', $cliente->telefone) }}" class="form-control" />
            @error('telefone')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="mb-0">
            <label class="form-label">Documento</label>
            <input name="documento" value="{{ old('documento', $cliente->documento) }}" class="form-control" />
            @error('documento')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="card-footer d-flex gap-2">
        <button class="btn btn-primary">Salvar</button>
        <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
@endsection



