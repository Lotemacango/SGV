@php($title = 'Relatório de Viagens - ' . $cliente->nome)
<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; font-size: 12px; }
        h1 { font-size: 18px; margin: 0 0 6px 0; }
        .muted { color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; }
        th { background: #f3f3f3; text-align: left; }
        .text-end { text-align: right; }
        .small { font-size: 11px; }
        .mb-2 { margin-bottom: 8px; }
        .mt-2 { margin-top: 8px; }
        .total { font-weight: bold; }
    </style>
</head>
<body>
    @if (!request('pdf'))
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
        <div class="small muted">Relatório gerado em {{ now()->format('d/m/Y H:i') }}</div>
        <a href="{{ request()->fullUrlWithQuery(['pdf' => 1]) }}" style="display:inline-block;background:#2563eb;color:#fff;text-decoration:none;padding:6px 10px;border-radius:6px;">Baixar PDF</a>
    </div>
    @endif
    <h1>{{ $title }}</h1>
    <div class="small muted">
        @if ($de) <span>De: {{ \Illuminate\Support\Carbon::parse($de)->format('d/m/Y') }}</span> @endif
        @if ($ate) <span>Até: {{ \Illuminate\Support\Carbon::parse($ate)->format('d/m/Y') }}</span> @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Origem</th>
                <th>Destino</th>
                <th>Partida</th>
                <th>Status</th>
                <th class="text-end">Preço (Kz)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($viagens as $v)
                <tr>
                    <td>{{ $v->origem }}</td>
                    <td>{{ $v->destino }}</td>
                    <td>{{ $v->data_partida->format('d/m/Y H:i') }}</td>
                    <td>{{ ucfirst($v->status) }}</td>
                    <td class="text-end">{{ $v->preco ? number_format($v->preco, 2, ',', '.') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="muted">Sem viagens no período selecionado.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-end total">Total</td>
                <td class="text-end total">{{ number_format($total, 2, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>


