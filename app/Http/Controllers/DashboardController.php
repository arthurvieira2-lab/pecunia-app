<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|JsonResponse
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

        $chartQuery = $user->transactions()
            ->orderBy('date')
            ->orderBy('id');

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

        // Monta os pontos individuais com evolução do saldo acumulado
        $formatoData = $periodo === 'historico' ? 'd/m/Y' : 'd/m';
        $saldoAcumulado = 0.0;

        $chartPoints = $chartTransactions->map(function ($item) use (&$saldoAcumulado, $formatoData) {
            $valor = (float) $item->amount;
            $saldoAcumulado += $item->type === 'entrada' ? $valor : -$valor;

                return [
                'id' => $item->id,
                'label' => $item->date->format($formatoData),
                'date' => $item->date->format('d/m/Y'),
                'raw_date' => $item->date->format('Y-m-d'),
                'title' => $item->title,
                'type' => $item->type,
                'amount' => $valor,
                'balance' => round($saldoAcumulado, 2),
                ];
        })->values();

        // Troca de período feita pelo gráfico (sem recarregar a página)
        if ($request->wantsJson()) {
            return response()->json([
                'periodo' => $periodo,
                'chartPoints' => $chartPoints,
            ]);
        }

        // Últimas movimentações (lista lateral)
        $recentTransactions = $user->transactions()
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit(6)
            ->get()
            ->map(fn ($item) => [
                'id' => $item->id,
                'date' => $item->date->format('d/m/Y'),
                'raw_date' => $item->date->format('Y-m-d'),
                'title' => $item->title,
                'type' => $item->type,
                'amount' => (float) $item->amount,
            ])
            ->values();

        return view('dashboard', compact(
            'ganhosMes',
            'gastosMes',
            'saldoLiquido',
            'periodo',
            'chartPoints',
            'recentTransactions'
        ));
    }
}