<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $mesAtual = now();

        // 3 cards fixos do mês atual
        $ganhosMes = (float) $user->transactions()
            ->where('type', 'entrada')
            ->whereMonth('date', $mesAtual->month)
            ->whereYear('date', $mesAtual->year)
            ->sum('amount');

        $gastosMes = (float) $user->transactions()
            ->where('type', 'saida')
            ->whereMonth('date', $mesAtual->month)
            ->whereYear('date', $mesAtual->year)
            ->sum('amount');

        $saldoLiquido = $ganhosMes - $gastosMes;

        // Filtro do gráfico: semana, mes ou historico
        $periodo = $request->query('periodo', 'mes');

        if (! in_array($periodo, ['semana', 'mes', 'historico'])) {
            $periodo = 'mes';
        }

        $chartQuery = $user->transactions()->orderBy('date');

        if ($periodo === 'semana') {
            $chartQuery->whereBetween('date', [
                now()->startOfWeek()->toDateString(),
                now()->endOfWeek()->toDateString(),
            ]);
        } elseif ($periodo === 'mes') {
            $chartQuery->whereMonth('date', $mesAtual->month)
                ->whereYear('date', $mesAtual->year);
        }

        $chartTransactions = $chartQuery->get();

        // Agrupa por dia (semana/mês) ou por mês/ano (histórico completo)
        $formatoData = $periodo === 'historico' ? 'm/Y' : 'd/m';
        $agrupado = $chartTransactions->groupBy(fn ($item) => $item->date->format($formatoData));

        $chartLabels = $agrupado->keys()->values();
        $chartEntradas = $agrupado->map(fn ($items) => (float) $items->where('type', 'entrada')->sum('amount'))->values();
        $chartSaidas = $agrupado->map(fn ($items) => (float) $items->where('type', 'saida')->sum('amount'))->values();

        return view('dashboard', compact(
            'ganhosMes',
            'gastosMes',
            'saldoLiquido',
            'periodo',
            'chartLabels',
            'chartEntradas',
            'chartSaidas'
        ));
    }
}