<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Viagem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class ViagemController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $status = $request->string('status')->toString();

        $viagens = Viagem::query()
            ->with('cliente')
            ->when($search, function ($query) use ($search) {
                $query->where('origem', 'like', "%{$search}%")
                    ->orWhere('destino', 'like', "%{$search}%");
            })
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('data_partida')
            ->paginate(10)
            ->withQueryString();

        $statuses = Viagem::STATUSES;
        $clientes = Cliente::orderBy('nome')->get(['id', 'nome']);
        return view('viagens.index', compact('viagens', 'search', 'status', 'statuses', 'clientes'));
    }

    public function create(): View
    {
        $clientes = Cliente::orderBy('nome')->get(['id', 'nome']);
        $statuses = Viagem::STATUSES;
        return view('viagens.create', compact('clientes', 'statuses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'cliente_id' => ['required', 'exists:clientes,id'],
            'origem' => ['required', 'string', 'max:255'],
            'destino' => ['required', 'string', 'max:255'],
            'data_partida' => ['required', 'date'],
            'data_retorno' => ['nullable', 'date', 'after_or_equal:data_partida'],
            'status' => ['required', 'string', Rule::in(Viagem::STATUSES)],
            'preco' => ['nullable', 'numeric', 'min:0'],
        ]);

        $viagem = Viagem::create($data);

        return redirect()->route('viagens.show', $viagem)->with('status', 'Viagem criada com sucesso.');
    }

    public function show(Viagem $viagem): View
    {
        $viagem->load('cliente');
        return view('viagens.show', compact('viagem'));
    }

    public function edit(Viagem $viagem): View
    {
        $clientes = Cliente::orderBy('nome')->get(['id', 'nome']);
        $statuses = Viagem::STATUSES;
        return view('viagens.edit', compact('viagem', 'clientes', 'statuses'));
    }

    public function update(Request $request, Viagem $viagem): RedirectResponse
    {
        $data = $request->validate([
            'cliente_id' => ['required', 'exists:clientes,id'],
            'origem' => ['required', 'string', 'max:255'],
            'destino' => ['required', 'string', 'max:255'],
            'data_partida' => ['required', 'date'],
            'data_retorno' => ['nullable', 'date', 'after_or_equal:data_partida'],
            'status' => ['required', 'string', Rule::in(Viagem::STATUSES)],
            'preco' => ['nullable', 'numeric', 'min:0'],
        ]);

        $viagem->update($data);

        return redirect()->route('viagens.show', $viagem)->with('status', 'Viagem atualizada.');
    }

    public function destroy(Viagem $viagem): RedirectResponse
    {
        $viagem->delete();
        return redirect()->route('viagens.index')->with('status', 'Viagem removida.');
    }

    public function relatorioViagens(Request $request)
    {
        $request->validate([
            'cliente_id' => ['required', 'exists:clientes,id'],
            'de' => ['nullable', 'date'],
            'ate' => ['nullable', 'date', 'after_or_equal:de'],
        ]);

        $cliente = Cliente::findOrFail($request->integer('cliente_id'));
        $de = $request->date('de');
        $ate = $request->date('ate');

        $viagens = Viagem::with('cliente')
            ->where('cliente_id', $cliente->id)
            ->when($de, fn ($q) => $q->whereDate('data_partida', '>=', $de))
            ->when($ate, fn ($q) => $q->whereDate('data_partida', '<=', $ate))
            ->orderBy('data_partida')
            ->get();

        $total = $viagens->sum('preco');

        $data = compact('cliente', 'viagens', 'de', 'ate', 'total');

        if ($request->boolean('pdf')) {
            $html = view('relatorios.viagens', $data)->render();

            $tempDir = storage_path('app/mpdf');
            if (!is_dir($tempDir)) {
                @mkdir($tempDir, 0777, true);
            }
  
            $mpdf = new \Mpdf\Mpdf(['tempDir' => $tempDir]);
            $mpdf->WriteHTML($html);
            $filename = 'relatorio-viagens-' . str($cliente->nome)->slug() . '.pdf';

            $content = $mpdf->Output($filename, \Mpdf\Output\Destination::STRING_RETURN);
            return response($content, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        }

        return view('relatorios.viagens', $data);
    }
}



