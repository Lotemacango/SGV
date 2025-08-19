@extends('layouts.dashboard')

@section('content')
<form method="post" action="{{ route('viagens.store') }}" class="card mx-auto" style="max-width: 860px;">
    @csrf
    <div class="card-header fw-medium">Nova Viagem</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label">Cliente</label>
                <select name="cliente_id" class="form-select">
                    @foreach ($clientes as $c)
                        <option value="{{ $c->id }}" @selected(old('cliente_id', request('cliente_id')) == $c->id)>{{ $c->nome }}</option>
                    @endforeach
                </select>
                @error('cliente_id')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    @foreach ($statuses as $s)
                        <option value="{{ $s }}" @selected(old('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                @error('status')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label">Origem</label>
                <input name="origem" value="{{ old('origem') }}" placeholder="Ex.: Luanda" class="form-control" required />
                @error('origem')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label">Destino</label>
                <input name="destino" value="{{ old('destino') }}" placeholder="Ex.: Benguela" class="form-control" required />
                @error('destino')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label">Data de Partida</label>
                <input type="datetime-local" name="data_partida" value="{{ old('data_partida') }}" class="form-control" required />
                @error('data_partida')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label">Data de Retorno</label>
                <input type="datetime-local" name="data_retorno" value="{{ old('data_retorno') }}" class="form-control" />
                @error('data_retorno')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label">Preço (Kz)</label>
                <input type="number" step="0.01" name="preco" value="{{ old('preco') }}" placeholder="0.00" class="form-control" />
                @error('preco')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
    <div class="card-footer d-flex gap-2">
        <button class="btn btn-primary">Salvar</button>
        <a href="{{ route('viagens.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
@endsection



