@extends('layouts.dashboard')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center gap-2 mb-3">
    <form method="get" class="d-flex gap-2">
        <input type="text" name="q" value="{{ $search }}" placeholder="Buscar cliente..." class="form-control" />
        <button class="btn btn-dark">Buscar</button>
    </form>
    <a href="{{ route('clientes.create') }}" class="btn btn-primary">Novo Cliente</a>
    </div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th class="text-end"></th>
                </tr>
            </thead>
            <tbody>
            @forelse ($clientes as $cliente)
                <tr>
                    <td>{{ $cliente->nome }}</td>
                    <td>{{ $cliente->email }}</td>
                    <td>{{ $cliente->telefone }}</td>
                    <td class="text-end">
                        <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-outline-secondary btn-sm">Abrir</a>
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



