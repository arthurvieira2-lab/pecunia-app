@extends('layouts.app')

@section('title', 'Dashboard - Pecunia APP')

@section('content')
<div class="min-h-screen">
    {{-- Cabeçalho --}}
    <header class="bg-white shadow-xs ring-1 ring-slate-200">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
            <h1 class="text-xl font-bold text-slate-900">Pecunia APP</h1>

            <div class="flex items-center gap-4">
                <span class="text-sm text-slate-600">
                    Olá, <strong class="text-slate-900">{{ auth()->user()->name }}</strong>
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="rounded-lg bg-slate-100 px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:bg-slate-200"
                    >
                        Sair
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl space-y-6 px-4 py-8">
        {{-- Mensagem de sucesso --}}
        @if (session('success'))
            <div class="rounded-lg bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 ring-1 ring-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        {{-- 3 Cards de Resumo do Mês --}}
        <section class="grid gap-4 md:grid-cols-3">
            <div class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200">
                <p class="text-sm font-medium text-slate-500">Ganhos do mês</p>
                <p class="mt-2 text-3xl font-bold text-emerald-600">
                    R$ {{ number_format($ganhosMes, 2, ',', '.') }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200">
                <p class="text-sm font-medium text-slate-500">Gastos do mês</p>
                <p class="mt-2 text-3xl font-bold text-rose-600">
                    R$ {{ number_format($gastosMes, 2, ',', '.') }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200">
                <p class="text-sm font-medium text-slate-500">Saldo líquido do mês</p>
                <p class="mt-2 text-3xl font-bold {{ $saldoLiquido >= 0 ? 'text-slate-900' : 'text-rose-600' }}">
                    R$ {{ number_format($saldoLiquido, 2, ',', '.') }}
                </p>
            </div>
        </section>

        {{-- Gráfico + Formulário de Entrada/Saída --}}
        <section class="grid gap-6 lg:grid-cols-3">
            {{-- Gráfico de Ganhos e Gastos --}}
            <div class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200 lg:col-span-2">
                <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-lg font-semibold text-slate-900">Evolução do Saldo</h2>

                    <div class="flex flex-wrap gap-2">
                        <a
                            href="{{ route('dashboard', ['periodo' => 'semana']) }}"
                            class="rounded-lg px-3 py-1.5 text-sm font-medium transition {{ $periodo === 'semana' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                        >
                            Essa semana
                        </a>
                        <a
                            href="{{ route('dashboard', ['periodo' => 'mes']) }}"
                            class="rounded-lg px-3 py-1.5 text-sm font-medium transition {{ $periodo === 'mes' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                        >
                            Esse mês
                        </a>
                        <a
                            href="{{ route('dashboard', ['periodo' => 'historico']) }}"
                            class="rounded-lg px-3 py-1.5 text-sm font-medium transition {{ $periodo === 'historico' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                        >
                            Histórico completo
                        </a>
                    </div>
                </div>

                @if ($chartPoints->isEmpty())
                    <div class="flex h-72 items-center justify-center rounded-xl border border-dashed border-slate-200 text-sm text-slate-500">
                        Nenhuma movimentação registrada neste período.
                    </div>
                @else
                    <div class="relative h-72">
                        <canvas id="financeChart"></canvas>
                    </div>
                @endif
            </div>

            {{-- Cadastro Rápido de Entrada ou Saída --}}
            <div class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200">
                <h2 class="mb-4 text-lg font-semibold text-slate-900">Nova movimentação</h2>

                <form method="POST" action="{{ route('transactions.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="type" class="block text-sm font-medium text-slate-700">Tipo</label>
                        <select
                            id="type"
                            name="type"
                            required
                            class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                        >
                            <option value="entrada" @selected(old('type') === 'entrada')>Entrada (Ganho)</option>
                            <option value="saida" @selected(old('type') === 'saida')>Saída (Gasto)</option>
                        </select>
                        @error('type')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="title" class="block text-sm font-medium text-slate-700">Título</label>
                        <input
                            id="title"
                            type="text"
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="Ex.: Salário, Mercado"
                            required
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                        >
                        @error('title')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="amount" class="block text-sm font-medium text-slate-700">Valor (R$)</label>
                        <input
                            id="amount"
                            type="number"
                            name="amount"
                            step="0.01"
                            min="0.01"
                            max="9999999999999.99"
                            value="{{ old('amount') }}"
                            placeholder="0,00"
                            required
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                        >   
                        >
                        @error('amount')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="date" class="block text-sm font-medium text-slate-700">Data</label>
                        <input
                            id="date"
                            type="date"
                            name="date"
                            value="{{ old('date', now()->toDateString()) }}"
                            required
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                        >
                        @error('date')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700"
                    >
                        Salvar movimentação
                    </button>
                </form>
            </div>
        </section>
    </main>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const canvas = document.getElementById('financeChart');

    if (canvas) {
        const chartPoints = @json($chartPoints);

        const formatBRL = (value) => new Intl.NumberFormat('pt-BR', {
            style: 'currency',
            currency: 'BRL'
        }).format(value);

        new Chart(canvas, {
            type: 'line',
            data: {
                labels: chartPoints.map(point => point.label),
                datasets: [
                    {
                        label: 'Saldo acumulado',
                        data: chartPoints.map(point => point.balance),
                        borderColor: '#334155',
                        backgroundColor: 'rgba(51, 65, 85, 0.08)',
                        borderWidth: 2,
                        tension: 0,
                        fill: true,
                        pointBackgroundColor: chartPoints.map(point =>
                            point.type === 'entrada' ? '#10b981' : '#f43f5e'
                        ),
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'nearest',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        display: false,
                    },
                    tooltip: {
                        callbacks: {
                            title: (items) => {
                                const point = chartPoints[items[0].dataIndex];
                                return `${point.title} (${point.date})`;
                            },
                            label: (item) => {
                                const point = chartPoints[item.dataIndex];
                                const sinal = point.type === 'entrada' ? '+' : '-';
                                return ` ${sinal} ${formatBRL(point.amount)}`;
                            },
                            afterLabel: (item) => {
                                const point = chartPoints[item.dataIndex];
                                return `Saldo: ${formatBRL(point.balance)}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (value) => formatBRL(value)
                        }
                    }
                }
            }
        });
    }
</script>
@endpush