@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Visão Geral</h2>
    <form class="d-flex align-items-center gap-2" method="get">
        <label class="form-label mb-0">Ano</label>
        <select name="year" class="form-select" style="width: 120px" onchange="this.form.submit()">
            @for($y = now()->year; $y >= now()->year - 5; $y--)
                <option value="{{ $y }}" @selected($year == $y)>{{ $y }}</option>
            @endfor
        </select>
    </form>
 </div>

<div class="row g-3 mb-3">
    <div class="col-12 col-xl-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="card-title">Viagens por Mês ({{ $year }})</span>
                <div class="text-secondary small">Total anual: {{ array_sum($monthlyTotals) }}</div>
            </div>
            <div class="card-body">
                <canvas id="chartMonthly" height="120"></canvas>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-4">
        <div class="card h-100">
            <div class="card-header">
                <span class="card-title">Distribuição por Status</span>
            </div>
            <div class="card-body">
                <canvas id="chartStatus" height="230"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header"><span class="card-title">Acesso Rápido</span></div>
            <div class="card-body d-flex gap-2 flex-wrap">
                <a href="{{ route('clientes.index') }}" class="btn btn-outline-primary"><i class="fa fa-users me-1"></i>Clientes</a>
                <a href="{{ route('viagens.index') }}" class="btn btn-outline-primary"><i class="fa fa-route me-1"></i>Viagens</a>
                <a href="{{ route('relatorios.viagens') }}" class="btn btn-outline-dark" target="_blank"><i class="fa fa-file-pdf me-1"></i>Relatórios</a>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header"><span class="card-title">Resumo</span></div>
            <div class="card-body">
                <ul class="list-unstyled mb-0 small text-secondary">
                    <li>Total de viagens no ano: <strong>{{ array_sum($monthlyTotals) }}</strong></li>
                    @foreach($statuses as $s)
                        <li>{{ ucfirst($s) }}: <strong>{{ array_sum($monthlyByStatus[$s]) }}</strong></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const labels = @json($labels);
const monthlyTotals = @json($monthlyTotals);
const monthlyByStatus = @json($monthlyByStatus);

const ctx1 = document.getElementById('chartMonthly');
new Chart(ctx1, {
    type: 'line',
    data: {
        labels,
        datasets: [
            {
                label: 'Total de Viagens',
                data: monthlyTotals,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.15)',
                tension: 0.35,
                fill: true,
                pointRadius: 3,
            },
            ...Object.entries(monthlyByStatus).map(([status, values]) => ({
                label: status.charAt(0).toUpperCase() + status.slice(1),
                data: values,
                borderWidth: 1,
                pointRadius: 2,
            }))
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        },
        scales: {
            y: { beginAtZero: true, ticks: { precision:0 } }
        }
    }
});

const ctx2 = document.getElementById('chartStatus');
const statusLabels = Object.keys(monthlyByStatus).map(s => s.charAt(0).toUpperCase() + s.slice(1));
const statusTotals = Object.values(monthlyByStatus).map(arr => arr.reduce((a,b) => a+b, 0));
new Chart(ctx2, {
    type: 'doughnut',
    data: {
        labels: statusLabels,
        datasets: [{
            data: statusTotals,
            backgroundColor: ['#2563eb', '#0ea5e9', '#10b981', '#ef4444']
        }]
    },
    options: {
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>
@endpush
@endsection



