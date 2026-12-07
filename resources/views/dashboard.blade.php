@extends('layouts.app')

@section('title', 'Dashboard - Pecunia APP')

@php
    // Saúde financeira: quanto da renda do mês já foi gasto (0 = tranquilo, 1+ = estourou)
    $ratio = $ganhosMes > 0 ? $gastosMes / $ganhosMes : ($gastosMes > 0 ? 1.5 : 0);
    $heat = min(1, max(0, ($ratio - 0.3) / 0.7));
    $targetHue = (int) round(140 * (1 - $heat));
    $statusLabel = $ratio < 0.5 ? 'Saúde financeira boa' : ($ratio < 0.8 ? 'Atenção aos gastos' : 'Gastos críticos');
    $mesNome = now()->locale('pt_BR')->isoFormat('MMMM [de] YYYY');
    $totalMovimentado = $ganhosMes + $gastosMes;
    $shareGanho = $totalMovimentado > 0 ? round($ganhosMes / $totalMovimentado * 100) : 0;
    $shareGasto = $totalMovimentado > 0 ? 100 - $shareGanho : 0;
@endphp

@push('head')
<style>
    /* ---------- Topo ---------- */
    .topbar { background: var(--paper); border-bottom: 1px solid var(--line); }
    .brand-name { font-family: var(--f-display); font-weight: 700; font-size: 22px; letter-spacing: -.02em; }
    .brand-sub  { display: none; }

    /* ---------- Grade ---------- */
    .bento { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 16px; }
    .c7 { grid-column: span 7; } .c5 { grid-column: span 5; } .c8 { grid-column: span 8; } .c4 { grid-column: span 4; }
    @media (max-width: 960px) { .c7, .c5, .c8, .c4 { grid-column: span 12; } }

    /* ---------- Saldo ---------- */
    .hero { position: relative; padding: 32px; background: var(--paper); border: 1px solid var(--line); border-top: 3px solid var(--accent); transition: border-color 1.4s; }
    .hero .mark { display: none; }
    .hero-value { font-size: clamp(40px, 6vw, 68px); line-height: 1; margin-top: 18px; font-weight: 700; color: var(--ink); }
    .hero-sub { margin-top: 14px; display: flex; align-items: center; gap: 10px; font-size: 14px; color: var(--ink-2); }
    .hero-actions { margin-top: 28px; display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    @media (max-width: 520px) { .hero-actions { grid-template-columns: 1fr; } .hero { padding: 24px 20px; } }
    .pill { display: inline-flex; align-items: center; gap: 8px; font: 600 12px/1 var(--f-body); color: var(--ink); }
    .pill i { width: 8px; height: 8px; background: var(--accent); display: block; transition: background 1.4s; }

    /* ---------- Ganhos / gastos ---------- */
    .stat { padding: 22px 24px; display: flex; flex-direction: column; justify-content: space-between; min-height: 150px; }
    .stat-head { display: flex; align-items: center; justify-content: space-between; }
    .stat-ico { display: none; }
    .stat-value { font-size: clamp(26px, 3vw, 36px); font-weight: 700; margin-top: 12px; line-height: 1; }
    .meter { height: 3px; background: var(--soft); margin-top: 18px; position: relative; }
    .meter > span { position: absolute; inset: 0 auto 0 0; }
    .meter-note { display: flex; justify-content: space-between; margin-top: 8px; font-size: 11px; color: var(--ink-2); }

    /* ---------- Gráfico ---------- */
    .panel { padding: 26px 28px 28px; }
    .panel-title { font-family: var(--f-display); font-weight: 700; font-size: 22px; letter-spacing: -.02em; }
    .tabs { display: inline-flex; border: 1px solid var(--line); }
    .tabs a { padding: 9px 14px; font: 600 12px/1 var(--f-body); color: var(--ink-2); border-right: 1px solid var(--line); }
    .tabs a:last-child { border-right: 0; }
    .tabs a:hover { color: var(--ink); background: var(--hover); }
    .tabs a.on { background: var(--ink); color: var(--on-ink); }

    /* ---------- Termômetro ---------- */
    .segs { display: block; height: 6px; background: var(--soft); margin-top: 18px; position: relative; }
    .segs span { position: absolute; inset: 0 auto 0 0; width: 0; background: var(--accent); transition: width 1s ease, background 1.4s; }
    .thermo-value { font-size: 40px; font-weight: 700; line-height: 1; margin-top: 14px; color: var(--ink); }

    /* ---------- Lista ---------- */
    .tx { display: flex; align-items: center; gap: 12px; padding: 12px 0; border-top: 1px solid var(--line); }
    .tx:first-child { border-top: 0; }
    .tx-ico { flex: none; width: 8px; height: 8px; }
    .tx-ico svg { display: none; }
    .tx-name { font-weight: 600; font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .tx-date { font-size: 11px; color: var(--ink-2); margin-top: 3px; }
    .tx-amount { font: 600 13px var(--f-body); white-space: nowrap; font-variant-numeric: tabular-nums; }
    .tx-tools { display: flex; gap: 2px; opacity: 0; transition: opacity .15s; }
    .tx:hover .tx-tools, .tx:focus-within .tx-tools { opacity: 1; }
    @media (hover: none) { .tx-tools { opacity: 1; } }
    .icon-btn { width: 28px; height: 28px; display: grid; place-items: center; background: transparent; border: 0; color: var(--ink-2); cursor: pointer; }
    .icon-btn:hover { background: var(--ink); color: #fff; }
    .icon-btn.del:hover { background: var(--gasto); }

    /* ---------- Aviso rápido ---------- */
    .toast { position: fixed; left: 50%; bottom: 24px; z-index: 80; transform: translate(-50%, 20px); opacity: 0; padding: 12px 18px; font: 600 13px var(--f-body); background: var(--ink); color: var(--on-ink); border-left: 4px solid var(--ganho); transition: opacity .2s, transform .2s; pointer-events: none; max-width: calc(100vw - 32px); }
    .toast.show { opacity: 1; transform: translate(-50%, 0); }
    .toast.error { border-left-color: var(--gasto); }

    /* ---------- Caixinha do ponto ---------- */
    #pointActionBox { background: var(--paper); color: var(--ink); border: 1px solid var(--ink); box-shadow: 6px 6px 0 rgba(0,0,0,.08); }
    #pointActionBox #selectedPointMeta { color: var(--ink-2); }

    /* ---------- Modais ---------- */
    .overlay { background: rgba(17, 24, 20, .45); }
    .modal { position: relative; background: var(--paper); border: 1px solid var(--ink); }
    .modal::before { content: ""; position: absolute; left: -1px; right: -1px; top: -1px; height: 4px; background: var(--stripe, var(--ink)); }
</style>
@endpush

@section('content')
<div id="dashState" hidden data-state="{{ json_encode(['hue' => $targetHue, 'recent' => $recentTransactions, 'points' => $chartPoints]) }}"></div>
<div class="min-h-screen">
    {{-- Cabeçalho --}}
    <header class="topbar">
        <div class="mx-auto flex max-w-[1200px] items-center justify-between px-5 py-3">
            <div class="flex items-center gap-3">
                <img src="{{ asset('logo.webp') }}" alt="Pecunia" class="h-10 w-10">
                <div>
                    <div class="brand-name gold-text">Pecunia</div>
                    <div class="brand-sub">Controle financeiro</div>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <span class="hidden text-sm text-slate-500 sm:block">
                    Olá, <strong class="font-bold text-slate-900">{{ auth()->user()->name }}</strong>
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-ghost">
                        Sair
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-[1200px] space-y-5 px-5 pb-16 pt-9">
        {{-- Mensagem de sucesso --}}
        @if (session('success'))
            <div class="rise glass flex items-center gap-3 px-5 py-3.5 text-sm font-semibold text-emerald-900">
                <span class="grid h-6 w-6 place-items-center bg-emerald-600 text-white">✓</span>
                {{ session('success') }}
            </div>
        @endif

        {{-- Título --}}
        <div class="rise flex flex-wrap items-end justify-between gap-3" style="--i:0">
            <div>
                <p class="eyebrow">{{ $mesNome }}</p>
                <h1 class="display mt-2 text-[34px] font-bold leading-none sm:text-[44px]">
                    Visão do mês
                </h1>
            </div>
            <span class="pill"><i></i>{{ $statusLabel }}</span>
        </div>

        <div class="bento">
            {{-- HERO: saldo líquido + ações --}}
            <section class="hero rise c7" id="heroBlock" style="--i:1">
                <img src="{{ asset('logo.webp') }}" alt="" class="mark">
                <div class="relative z-[1]">
                    <p class="eyebrow">Saldo líquido do mês</p>
                    <p class="hero-value num gold-text" data-count="{{ $saldoLiquido }}">
                        R$ {{ number_format($saldoLiquido, 2, ',', '.') }}
                    </p>
                    <p class="hero-sub">
                        <span class="inline-block h-2 w-2" style="background: {{ $saldoLiquido >= 0 ? '#34d399' : '#fb7185' }}"></span>
                        {{ $saldoLiquido >= 0 ? 'Você está no azul este mês' : 'Você está no vermelho este mês' }}
                    </p>
                </div>

                <div class="hero-actions">
                    <button type="button" id="btnOpenGanhos" class="btn btn-ganho">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><path d="M12 5v14M5 12h14"/></svg>
                        Cadastrar Ganhos
                    </button>
                    <button type="button" id="btnOpenGastos" class="btn btn-gasto">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><path d="M5 12h14"/></svg>
                        Cadastrar Gastos
                    </button>
                </div>
            </section>

            {{-- Ganhos + Gastos --}}
            <div class="c5 grid gap-5" id="statsBlock">
                <section class="glass stat rise" style="--i:2">
                    <div>
                        <div class="stat-head">
                            <span class="eyebrow">Ganhos do mês</span>
                            <span class="stat-ico" style="background: var(--ganho)">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M7 17 17 7M9 7h8v8"/></svg>
                            </span>
                        </div>
                        <p class="stat-value num" style="color: var(--ganho)" data-count="{{ $ganhosMes }}">R$ {{ number_format($ganhosMes, 2, ',', '.') }}</p>
                    </div>
                    <div>
                        <div class="meter"><span style="width: {{ $shareGanho }}%; background: var(--ganho)"></span></div>
                        <div class="meter-note"><span>{{ $shareGanho }}% do movimentado</span><span>entradas</span></div>
                    </div>
                </section>

                <section class="glass stat rise" style="--i:3">
                    <div>
                        <div class="stat-head">
                            <span class="eyebrow">Gastos do mês</span>
                            <span class="stat-ico" style="background: var(--gasto)">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M7 7l10 10M17 9v8H9"/></svg>
                            </span>
                        </div>
                        <p class="stat-value num" style="color: var(--gasto)" data-count="{{ $gastosMes }}">R$ {{ number_format($gastosMes, 2, ',', '.') }}</p>
                    </div>
                    <div>
                        <div class="meter"><span style="width: {{ $shareGasto }}%; background: var(--gasto)"></span></div>
                        <div class="meter-note"><span>{{ $shareGasto }}% do movimentado</span><span>saídas</span></div>
                    </div>
                </section>
            </div>

            {{-- Gráfico --}}
            <section class="glass panel rise c8" style="--i:4">
                <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="eyebrow">Linha do tempo</p>
                        <h2 class="panel-title mt-2">Evolução do Saldo</h2>
                    </div>

                    <div class="tabs" id="periodTabs">
                        <a href="{{ route('dashboard', ['periodo' => 'semana']) }}" class="{{ $periodo === 'semana' ? 'on' : '' }}">Essa semana</a>
                        <a href="{{ route('dashboard', ['periodo' => 'mes']) }}" class="{{ $periodo === 'mes' ? 'on' : '' }}">Esse mês</a>
                        <a href="{{ route('dashboard', ['periodo' => 'historico']) }}" class="{{ $periodo === 'historico' ? 'on' : '' }}">Histórico completo</a>
                    </div>
                </div>

                <div id="chartEmpty" class="{{ $chartPoints->isEmpty() ? '' : 'hidden' }}">
                    <div class="flex h-80 flex-col items-center justify-center gap-3 border border-dashed border-slate-400/60 text-center text-sm text-slate-500">
                        <img src="{{ asset('logo.webp') }}" alt="" class="h-14 w-14 opacity-40 grayscale">
                        Nenhuma movimentação registrada neste período.
                    </div>
                </div>

                <div id="chartWrap" class="{{ $chartPoints->isEmpty() ? 'hidden' : '' }}">
                    <div class="relative h-80">
                        <canvas id="financeChart"></canvas>

                        {{-- Caixinha flutuante logo abaixo do ponto clicado --}}
                        <div id="pointActionBox" class="absolute z-20 hidden w-72 max-w-[calc(100%-16px)] p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p id="selectedPointTitle" class="truncate text-sm font-bold"></p>
                                    <p id="selectedPointMeta" class="mt-1 text-xs text-slate-300"></p>
                                </div>

                                <button type="button" id="btnCloseActionBox" class="px-1.5 py-0.5 text-xs font-medium text-slate-400 transition hover:bg-slate-100 hover:text-slate-900" title="Fechar">✕</button>
                            </div>

                            <div class="mt-3 flex items-center gap-2">
                                <button type="button" id="btnOpenEdit" class="btn btn-gold btn-sm flex-1">Editar</button>
                                <button type="button" id="btnOpenDelete" class="btn btn-gasto btn-sm flex-1">Excluir</button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Termômetro + últimas movimentações --}}
            <div class="c4 grid gap-5 content-start" id="sideBlock">
                <section class="glass rise p-6" style="--i:5">
                    <p class="eyebrow">Termômetro de gastos</p>
                    <p class="thermo-value num">{{ $ganhosMes > 0 ? round($ratio * 100) . '%' : ($gastosMes > 0 ? '—' : '0%') }}</p>
                    <p class="mt-2 text-[13px] text-slate-600">
                        {{ $ganhosMes > 0 ? 'da sua renda do mês já foi gasta' : ($gastosMes > 0 ? 'gastos sem ganhos registrados' : 'nada gasto até agora') }}
                    </p>
                    <div class="segs" id="segs" data-ratio="{{ min($ratio, 1) }}"></div>
                    <div class="meter-note mt-3"><span>0%</span><span>50%</span><span>100%</span></div>
                </section>

                <section class="glass rise p-6" style="--i:6">
                    <p class="eyebrow mb-3">Últimas movimentações</p>

                    @forelse ($recentTransactions as $recent)
                        <div class="tx">
                            <span class="tx-ico" style="background: {{ $recent['type'] === 'entrada' ? 'var(--ganho)' : 'var(--gasto)' }}">
                                @if ($recent['type'] === 'entrada')
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><path d="M7 17 17 7M9 7h8v8"/></svg>
                                @else
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><path d="M7 7l10 10M17 9v8H9"/></svg>
                                @endif
                            </span>

                            <div class="min-w-0 flex-1">
                                <p class="tx-name">{{ $recent['title'] }}</p>
                                <p class="tx-date">{{ $recent['date'] }}</p>
                            </div>

                            <div class="tx-tools">
                                <button type="button" class="icon-btn" title="Editar" data-edit="{{ $recent['id'] }}">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 20h4L19 9l-4-4L4 16v4z"/></svg>
                                </button>
                                <button type="button" class="icon-btn del" title="Excluir" data-delete="{{ $recent['id'] }}">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 7h14M10 11v6M14 11v6M7 7l1 13h8l1-13M9 7V4h6v3"/></svg>
                                </button>
                            </div>

                            <p class="tx-amount" style="color: {{ $recent['type'] === 'entrada' ? 'var(--ganho)' : 'var(--gasto)' }}">
                                {{ $recent['type'] === 'entrada' ? '+' : '−' }} R$ {{ number_format($recent['amount'], 2, ',', '.') }}
                            </p>
                        </div>
                    @empty
                        <p class="py-6 text-center text-sm text-slate-500">Nada por aqui ainda. Cadastre seu primeiro ganho ou gasto.</p>
                    @endforelse
                </section>
            </div>
        </div>
    </main>
</div>

{{-- Modal compartilhado de Cadastro e Edição (escurece o fundo) --}}
<div id="transactionModal" class="overlay fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="modal w-full max-w-md p-7">
        <div class="mb-6 flex items-start justify-between">
            <div>
                <p class="eyebrow" id="modalEyebrow">Nova movimentação</p>
                <h3 id="modalHeading" class="display mt-2 text-2xl font-bold">Cadastrar Ganhos</h3>
            </div>

            <button type="button" id="btnCloseModal" class="icon-btn" title="Fechar">✕</button>
        </div>

        <form id="transactionForm" method="POST" action="{{ route('transactions.store') }}" class="space-y-5">
            @csrf
            <input type="hidden" id="modal_method" name="_method" value="PUT" disabled>
            <input type="hidden" id="modal_date" name="date" value="{{ now()->toDateString() }}">

            {{-- Exibido apenas no modo Edição --}}
            <div id="modalTypeWrapper" class="field hidden">
                <label for="modal_type">Tipo</label>
                <select id="modal_type" name="type" required>
                    <option value="entrada" @selected(old('type') === 'entrada')>Entrada (Ganho)</option>
                    <option value="saida" @selected(old('type') === 'saida')>Saída (Gasto)</option>
                </select>
                @error('type')
                    <p class="err">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="modal_title">Título</label>
                <input id="modal_title" type="text" name="title" value="{{ old('title') }}" placeholder="Ex.: Salário, Mercado" required>
                @error('title')
                    <p class="err">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="modal_amount">Valor (R$)</label>
                <input id="modal_amount" type="number" name="amount" step="0.01" min="0.01" max="9999999999999.99" value="{{ old('amount') }}" placeholder="0,00" required>
                @error('amount')
                    <p class="err">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" id="btnCancelModal" class="btn btn-ghost">Cancelar</button>
                <button type="submit" id="modalSubmitBtn" class="btn btn-ganho">Salvar ganho</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal de Confirmação de Exclusão --}}
<div id="deleteModal" class="overlay fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="deleteModalHeading">
    <div class="modal w-full max-w-sm p-7" style="--stripe: var(--gasto)">
        <p class="eyebrow">Ação irreversível</p>
        <p id="deleteModalHeading" class="display mt-3 text-xl font-bold">
            Tem certeza que quer excluir este item?
        </p>

        <form id="deleteTransactionForm" method="POST" class="mt-7 flex justify-end gap-3">
            @csrf
            @method('DELETE')

            <button type="button" id="btnCancelDelete" class="btn btn-ghost">Cancelar</button>
            <button type="submit" class="btn btn-gasto">Sim, excluir</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const storeTransactionUrl = @json(route('transactions.store'));
    const transactionBaseUrl = @json(url('/transactions'));
    const todayDate = @json(now()->toDateString());
    let recentTransactions = @json($recentTransactions);
    let targetHue = @json($targetHue);

    const formatBRL = (value) => new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    }).format(value);

    // ---------- Cor dinâmica: começa verde e desliza até a cor real da saúde financeira ----------
    setTimeout(() => document.documentElement.style.setProperty('--hue', targetHue), 350);

    // ---------- Contagem animada dos valores ----------
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const runCountUp = (root = document) => root.querySelectorAll('[data-count]').forEach((el) => {
        const end = Number(el.dataset.count);
        if (reduceMotion || !end) return;
        const start = performance.now();
        const tick = (now) => {
            const p = Math.min(1, (now - start) / 1100);
            const eased = 1 - Math.pow(1 - p, 4);
            el.textContent = formatBRL(end * eased).replace(/ /g, ' ');
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    });
    runCountUp();

    // ---------- Termômetro (barra simples) ----------
    const initThermo = () => {
        const segsBox = document.getElementById('segs');
        const segFill = document.createElement('span');
        segsBox.appendChild(segFill);
        setTimeout(() => { segFill.style.width = `${Math.min(1, Number(segsBox.dataset.ratio)) * 100}%`; }, 400);
    };
    initThermo();

    // ---------- Controle do Modal compartilhado (Cadastro e Edição) ----------
    const transactionModal = document.getElementById('transactionModal');
    const transactionForm = document.getElementById('transactionForm');
    const modalHeading = document.getElementById('modalHeading');
    const modalEyebrow = document.getElementById('modalEyebrow');
    const modalMethodInput = document.getElementById('modal_method');
    const modalDateInput = document.getElementById('modal_date');
    const modalTypeWrapper = document.getElementById('modalTypeWrapper');
    const modalTypeInput = document.getElementById('modal_type');
    const modalTitleInput = document.getElementById('modal_title');
    const modalAmountInput = document.getElementById('modal_amount');
    const modalSubmitBtn = document.getElementById('modalSubmitBtn');
    const modalBox = transactionModal.querySelector('.modal');
    const btnCloseModal = document.getElementById('btnCloseModal');
    const btnCancelModal = document.getElementById('btnCancelModal');

    // Controle do Modal de Confirmação de Exclusão
    const deleteModal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteTransactionForm');
    const btnCancelDelete = document.getElementById('btnCancelDelete');

    const showModal = () => {
        transactionModal.classList.remove('hidden');
        transactionModal.classList.add('flex');
        modalTitleInput.focus();
    };

    const closeTransactionModal = () => {
        transactionModal.classList.add('hidden');
        transactionModal.classList.remove('flex');
    };

    const openDeleteModal = (point) => {
        deleteForm.action = `${transactionBaseUrl}/${point.id}`;
        deleteModal.classList.remove('hidden');
        deleteModal.classList.add('flex');
        btnCancelDelete.focus();
    };

    const closeDeleteModal = () => {
        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('flex');
    };

    const openCreateModal = (type, preserveValues = false) => {
        transactionForm.action = storeTransactionUrl;
        modalMethodInput.disabled = true;
        modalTypeWrapper.classList.add('hidden');
        modalTypeInput.value = type;
        modalDateInput.value = todayDate;
        modalEyebrow.textContent = 'Nova movimentação';

        if (!preserveValues) {
            modalTitleInput.value = '';
            modalAmountInput.value = '';
        }

        if (type === 'entrada') {
            modalHeading.textContent = 'Cadastrar Ganhos';
            modalTitleInput.placeholder = 'Ex.: Salário, Freelance';
            modalSubmitBtn.textContent = 'Salvar ganho';
            modalSubmitBtn.className = 'btn btn-ganho';
            modalBox.style.setProperty('--stripe', 'var(--ganho)');
        } else {
            modalHeading.textContent = 'Cadastrar Gastos';
            modalTitleInput.placeholder = 'Ex.: Mercado, Aluguel';
            modalSubmitBtn.textContent = 'Salvar gasto';
            modalSubmitBtn.className = 'btn btn-gasto';
            modalBox.style.setProperty('--stripe', 'var(--gasto)');
        }

        showModal();
    };

    const openEditModal = (point) => {
        transactionForm.action = `${transactionBaseUrl}/${point.id}`;
        modalMethodInput.disabled = false;
        modalTypeWrapper.classList.remove('hidden');

        modalTypeInput.value = point.type;
        modalTitleInput.value = point.title;
        modalAmountInput.value = Number(point.amount).toFixed(2);
        modalDateInput.value = point.raw_date;

        modalEyebrow.textContent = 'Edição';
        modalHeading.textContent = 'Editar movimentação';
        modalTitleInput.placeholder = 'Ex.: Salário, Mercado';
        modalSubmitBtn.textContent = 'Salvar alterações';
        modalSubmitBtn.className = 'btn btn-gold';
        modalBox.style.setProperty('--stripe', 'var(--gold-2)');

        showModal();
    };

    // Delegação: os botões ficam dentro do bloco do saldo, que é trocado sem recarregar a página
    document.addEventListener('click', (e) => {
        if (e.target.closest('#btnOpenGanhos')) openCreateModal('entrada');
        if (e.target.closest('#btnOpenGastos')) openCreateModal('saida');
    });
    btnCloseModal.addEventListener('click', closeTransactionModal);
    btnCancelModal.addEventListener('click', closeTransactionModal);
    btnCancelDelete.addEventListener('click', closeDeleteModal);

    // Editar/Excluir pela lista de últimas movimentações (delegação: a lista é trocada sem recarregar)
    document.addEventListener('click', (e) => {
        const editBtn = e.target.closest('[data-edit]');
        if (editBtn) {
            const item = recentTransactions.find((t) => t.id === Number(editBtn.dataset.edit));
            if (item) openEditModal(item);
            return;
        }

        const deleteBtn = e.target.closest('[data-delete]');
        if (deleteBtn) {
            const item = recentTransactions.find((t) => t.id === Number(deleteBtn.dataset.delete));
            if (item) openDeleteModal(item);
        }
    });

    // ---------- Aviso rápido ----------
    let toastTimer = null;
    const toast = (message, isError = false) => {
        let box = document.getElementById('toast');
        if (!box) {
            box = document.createElement('div');
            box.id = 'toast';
            box.setAttribute('role', 'status');
            document.body.appendChild(box);
        }
        box.textContent = message;
        box.className = 'toast' + (isError ? ' error' : '');
        requestAnimationFrame(() => box.classList.add('show'));
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => box.classList.remove('show'), 2800);
    };

    // ---------- Cadastrar / editar / excluir sem recarregar a página ----------
    let refreshDashboard = async () => window.location.reload();

    const submitWithoutReload = async (form, closeModal) => {
        const submitButton = form.querySelector('button[type="submit"]');
        submitButton.disabled = true;

        let data = {};
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            data = await response.json().catch(() => ({}));

            if (response.status === 422) {
                const firstError = Object.values(data.errors || {})[0];
                toast(firstError ? firstError[0] : 'Confira os campos e tente de novo.', true);
                submitButton.disabled = false;
                return;
            }
            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }
        } catch (error) {
            submitButton.disabled = false;
            form.submit();   // se o envio em segundo plano falhar, usa o envio normal
            return;
        }

        closeModal();
        submitButton.disabled = false;
        toast(data.message || 'Feito.');

        try {
            await refreshDashboard();
        } catch (error) {
            window.location.reload();
        }
    };

    transactionForm.addEventListener('submit', (e) => {
        e.preventDefault();
        submitWithoutReload(transactionForm, closeTransactionModal);
    });

    deleteForm.addEventListener('submit', (e) => {
        e.preventDefault();
        submitWithoutReload(deleteForm, closeDeleteModal);
    });
    // Fecha os modais ao clicar no fundo escurecido ou apertar ESC
    transactionModal.addEventListener('click', (e) => {
        if (e.target === transactionModal) {
            closeTransactionModal();
        }
    });

    deleteModal.addEventListener('click', (e) => {
        if (e.target === deleteModal) {
            closeDeleteModal();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (!transactionModal.classList.contains('hidden')) {
                closeTransactionModal();
            }
            if (!deleteModal.classList.contains('hidden')) {
                closeDeleteModal();
            }
        }
    });

    @if ($errors->any())
        openCreateModal(@json(old('type', 'entrada')), true);
    @endif

    // ---------- Gráfico de Evolução do Saldo + Caixinha de Editar/Excluir ----------
    const canvas = document.getElementById('financeChart');

    if (canvas) {
        let chartPoints = @json($chartPoints);

        const actionBox = document.getElementById('pointActionBox');
        const selectedTitle = document.getElementById('selectedPointTitle');
        const selectedMeta = document.getElementById('selectedPointMeta');
        const btnOpenEdit = document.getElementById('btnOpenEdit');
        const btnOpenDelete = document.getElementById('btnOpenDelete');
        const btnCloseActionBox = document.getElementById('btnCloseActionBox');

        let selectedPoint = null;

        const closeActionBox = () => {
            actionBox.classList.add('hidden');
        };

        const openActionBox = (point, pointElement) => {
            selectedPoint = point;

            const sinal = point.type === 'entrada' ? '+' : '-';
            const corValor = point.type === 'entrada' ? 'text-emerald-600' : 'text-rose-600';

            selectedTitle.textContent = point.title;
            selectedMeta.innerHTML = `${point.date} • <span class="font-semibold ${corValor}">${sinal} ${formatBRL(point.amount)}</span>`;

            actionBox.classList.remove('hidden');

            const padding = 8;
            const boxWidth = actionBox.offsetWidth;
            const containerWidth = canvas.clientWidth;

            let left = pointElement.x - (boxWidth / 2);
            left = Math.max(padding, Math.min(left, containerWidth - boxWidth - padding));

            actionBox.style.left = `${left}px`;
            actionBox.style.top = `${pointElement.y + 12}px`;
        };

        btnOpenEdit.addEventListener('click', () => {
            if (!selectedPoint) return;
            closeActionBox();
            openEditModal(selectedPoint);
        });

        btnOpenDelete.addEventListener('click', () => {
            if (!selectedPoint) return;
            closeActionBox();
            openDeleteModal(selectedPoint);
        });

        btnCloseActionBox.addEventListener('click', closeActionBox);

        document.addEventListener('click', (e) => {
            if (!actionBox.classList.contains('hidden') && !actionBox.contains(e.target) && e.target !== canvas) {
                closeActionBox();
            }
        });

        // Visual do Chart.js
        Chart.defaults.font.family = '"JetBrains Mono", ui-monospace, monospace';
        Chart.defaults.font.size = 11;
        const isDark = () => document.documentElement.getAttribute('data-theme') === 'dark';
        const cssVar = (name) => getComputedStyle(document.documentElement).getPropertyValue(name).trim();
        Chart.defaults.color = cssVar('--ink-2');

        const ctx = canvas.getContext('2d');
        const lineColor = `hsl(${targetHue} 80% 38%)`;
        const fill = ctx.createLinearGradient(0, 0, 0, 320);
        fill.addColorStop(0, `hsl(${targetHue} 90% 46% / .22)`);
        fill.addColorStop(1, `hsl(${targetHue} 90% 46% / 0)`);

        const pointColors = (points) => points.map(point => point.type === 'entrada' ? '#05a548' : '#e5173f');

        const financeChart = new Chart(canvas, {
            type: 'line',
            data: {
                labels: chartPoints.map(point => point.label),
                datasets: [
                    {
                        label: 'Saldo acumulado',
                        data: chartPoints.map(point => point.balance),
                        borderColor: lineColor,
                        backgroundColor: fill,
                        borderWidth: 2,
                        tension: 0,
                        fill: true,
                        pointStyle: 'rect',
                        pointBackgroundColor: pointColors(chartPoints),
                        pointBorderColor: cssVar('--paper'),
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 9,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 500 },
                interaction: {
                    mode: 'nearest',
                    intersect: false,
                },
                onHover: (event, elements) => {
                    event.native.target.style.cursor = elements.length ? 'pointer' : 'default';
                },
                onClick: (event, elements, chart) => {
                    if (!elements.length) {
                        closeActionBox();
                        return;
                    }

                    const { datasetIndex, index } = elements[0];
                    const pointElement = chart.getDatasetMeta(datasetIndex).data[index];
                    openActionBox(chartPoints[index], pointElement);
                },
                plugins: {
                    legend: {
                        display: false,
                    },
                    tooltip: {
                        backgroundColor: 'rgba(17, 24, 20, .95)',
                        borderColor: '#111814',
                        borderWidth: 1,
                        cornerRadius: 0,
                        padding: 12,
                        titleFont: { family: 'Manrope, sans-serif', weight: '700', size: 13 },
                        bodyFont: { size: 12 },
                        displayColors: false,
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
                    x: {
                        grid: { display: false },
                        border: { color: cssVar('--ink-2') },
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: cssVar('--line'), borderDash: [3, 4] },
                        border: { display: false },
                        ticks: {
                            callback: (value) => formatBRL(value)
                        }
                    }
                }
            }
        });


        // ---------- Troca de período sem recarregar a página ----------
        const periodTabs = document.getElementById('periodTabs');
        const chartWrap = document.getElementById('chartWrap');
        const chartEmpty = document.getElementById('chartEmpty');
        let loadingPeriod = false;

        const showPoints = (points) => {
            chartPoints = points;
            closeActionBox();
            chartWrap.classList.toggle('hidden', points.length === 0);
            chartEmpty.classList.toggle('hidden', points.length > 0);

            financeChart.data.labels = points.map(p => p.label);
            financeChart.data.datasets[0].data = points.map(p => p.balance);
            financeChart.data.datasets[0].pointBackgroundColor = pointColors(points);
            financeChart.update();
        };

        periodTabs.addEventListener('click', async (e) => {
            const link = e.target.closest('a');
            if (!link || e.metaKey || e.ctrlKey || e.shiftKey || loadingPeriod) return;
            e.preventDefault();

            loadingPeriod = true;
            chartWrap.style.opacity = '.45';
            try {
                const response = await fetch(link.href, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                if (!response.ok) throw new Error('HTTP ' + response.status);
                const data = await response.json();

                periodTabs.querySelectorAll('a').forEach(a => a.classList.toggle('on', a === link));
                history.replaceState(null, '', link.href);
                showPoints(data.chartPoints);
            } catch (error) {
                window.location.href = link.href;   // se algo falhar, volta ao comportamento antigo
            } finally {
                chartWrap.style.opacity = '';
                loadingPeriod = false;
            }
        });
        // Recarrega só os blocos que mudam (saldo, cards, termômetro, lista e gráfico)
        const applyChartColors = () => {
            const dataset = financeChart.data.datasets[0];
            dataset.borderColor = `hsl(${targetHue} 80% 38%)`;
            const gradient = ctx.createLinearGradient(0, 0, 0, 320);
            gradient.addColorStop(0, `hsl(${targetHue} 90% 46% / .22)`);
            gradient.addColorStop(1, `hsl(${targetHue} 90% 46% / 0)`);
            dataset.backgroundColor = gradient;
        };

        refreshDashboard = async () => {
            const response = await fetch(window.location.href, {
                headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!response.ok) throw new Error('HTTP ' + response.status);

            const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
            const state = JSON.parse(doc.getElementById('dashState').dataset.state);

            ['heroBlock', 'statsBlock', 'sideBlock'].forEach((id) => {
                const fresh = doc.getElementById(id);
                const current = document.getElementById(id);
                if (!fresh || !current) return;
                fresh.classList.remove('rise');
                fresh.querySelectorAll('.rise').forEach((el) => el.classList.remove('rise'));
                current.replaceWith(fresh);
            });

            recentTransactions = state.recent;
            targetHue = state.hue;
            document.documentElement.style.setProperty('--hue', state.hue);
            runCountUp();
            initThermo();
            applyChartColors();
            showPoints(state.points);
        };
        // Atualiza as cores do gráfico quando o tema muda
        window.addEventListener('themechange', () => {
            const ink2 = cssVar('--ink-2');
            Chart.defaults.color = ink2;
            financeChart.options.scales.x.border.color = ink2;
            financeChart.options.scales.y.grid.color = cssVar('--line');
            financeChart.data.datasets[0].pointBorderColor = cssVar('--paper');
            financeChart.update('none');
        });
    }
</script>
@endpush