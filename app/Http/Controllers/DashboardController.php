<?php

namespace App\Http\Controllers;

use App\Models\Viagem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $year = (int) $request->input('year', (int) now()->year);

        $labels = ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'];
        $months = range(1, 12);

        $totalsMap = Viagem::query()
            ->selectRaw('MONTH(data_partida) as m, COUNT(*) as c')
            ->whereYear('data_partida', $year)
            ->groupBy('m')
            ->pluck('c', 'm')
            ->all();

        $monthlyTotals = [];
        foreach ($months as $m) {
            $monthlyTotals[] = (int) ($totalsMap[$m] ?? 0);
        }

        $statuses = Viagem::STATUSES;
        $monthlyByStatus = [];
        foreach ($statuses as $status) {
            $map = Viagem::query()
                ->selectRaw('MONTH(data_partida) as m, COUNT(*) as c')
                ->whereYear('data_partida', $year)
                ->where('status', $status)
                ->groupBy('m')
                ->pluck('c', 'm')
                ->all();
            $series = [];
            foreach ($months as $m) {
                $series[] = (int) ($map[$m] ?? 0);
            }
            $monthlyByStatus[$status] = $series;
        }

        $totalYear = array_sum($monthlyTotals);
        $todayCount = Viagem::whereDate('data_partida', now()->toDateString())->count();
        $pendingCount = Viagem::whereYear('data_partida', $year)->where('status', 'agendado')->count();
        $approvedCount = Viagem::whereYear('data_partida', $year)->where('status', 'concluido')->count();
        $rejectedCount = Viagem::whereYear('data_partida', $year)->where('status', 'cancelado')->count();
        $approvalRate = $totalYear > 0 ? round(($approvedCount / $totalYear) * 100) : 0;

        return view('dashboard', [
            'labels' => $labels,
            'monthlyTotals' => $monthlyTotals,
            'monthlyByStatus' => $monthlyByStatus,
            'statuses' => $statuses,
            'year' => $year,
            'totalYear' => $totalYear,
            'todayCount' => $todayCount,
            'pendingCount' => $pendingCount,
            'approvedCount' => $approvedCount,
            'rejectedCount' => $rejectedCount,
            'approvalRate' => $approvalRate,
        ]);
    }
}



