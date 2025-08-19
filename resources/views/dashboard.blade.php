@extends('layouts.dashboard')

@section('content')
<div class="row g-3">
    <div class="col-12 col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title mb-2">Clientes</h5>
                <p class="card-text">Gerencie seus clientes.</p>
                <a href="{{ route('clientes.index') }}" class="btn btn-dark">Abrir</a>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title mb-2">Viagens</h5>
                <p class="card-text">Agende e acompanhe viagens.</p>
                <a href="{{ route('viagens.index') }}" class="btn btn-dark">Abrir</a>
            </div>
        </div>
    </div>
</div>
@endsection



