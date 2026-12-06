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

        {{-- Gráfico em largura total + Botões de Cadastro --}}
        <section class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-slate-200">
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
                <div class="flex h-80 items-center justify-center rounded-xl border border-dashed border-slate-200 text-sm text-slate-500">
                    Nenhuma movimentação registrada neste período.
                </div>
            @else
                <div class="relative h-80">
                    <canvas id="financeChart"></canvas>

                    {{-- Caixinha flutuante logo abaixo do ponto clicado --}}
                    <div
                        id="pointActionBox"
                        class="absolute z-20 hidden w-72 max-w-[calc(100%-16px)] rounded-xl border border-slate-200 bg-white p-3.5 shadow-lg ring-1 ring-slate-900/5"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p id="selectedPointTitle" class="truncate text-sm font-semibold text-slate-900"></p>
                                <p id="selectedPointMeta" class="text-xs text-slate-600"></p>
                            </div>

                            <button
                                type="button"
                                id="btnCloseActionBox"
                                class="rounded-md px-1.5 py-0.5 text-xs font-medium text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                                title="Fechar"
                            >
                                ✕
                            </button>
                        </div>

                        <div class="mt-3 flex items-center gap-2">
                            <button
                                type="button"
                                id="btnOpenEdit"
                                class="flex-1 rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-slate-800"
                            >
                                Editar
                            </button>

                            <button
                                type="button"
                                id="btnOpenDelete"
                                class="flex-1 rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-rose-700"
                            >
                                Excluir
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Botões de Cadastro --}}
            <div class="mt-6 grid grid-cols-1 gap-3 border-t border-slate-100 pt-5 sm:grid-cols-2">
                <button
                    type="button"
                    id="btnOpenGanhos"
                    class="w-full rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700"
                >
                    Cadastrar Ganhos
                </button>

                <button
                    type="button"
                    id="btnOpenGastos"
                    class="w-full rounded-xl bg-rose-600 px-4 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-rose-700"
                >
                    Cadastrar Gastos
                </button>
            </div>
        </section>
    </main>
</div>

{{-- Modal compartilhado de Cadastro e Edição (escurece o fundo) --}}
<div
    id="transactionModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-[1px]"
>
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl ring-1 ring-slate-200">
        <div class="mb-4 flex items-center justify-between">
            <h3 id="modalHeading" class="text-lg font-semibold text-slate-900">Cadastrar Ganhos</h3>

            <button
                type="button"
                id="btnCloseModal"
                class="rounded-lg px-2 py-1 text-sm font-medium text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                title="Fechar"
            >
                ✕
            </button>
        </div>

        <form id="transactionForm" method="POST" action="{{ route('transactions.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" id="modal_method" name="_method" value="PUT" disabled>
            <input type="hidden" id="modal_date" name="date" value="{{ now()->toDateString() }}">

            {{-- Exibido apenas no modo Edição --}}
            <div id="modalTypeWrapper" class="hidden">
                <label for="modal_type" class="block text-sm font-medium text-slate-700">Tipo</label>
                <select
                    id="modal_type"
                    name="type"
                    required
                    class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500/20"
                >
                    <option value="entrada" @selected(old('type') === 'entrada')>Entrada (Ganho)</option>
                    <option value="saida" @selected(old('type') === 'saida')>Saída (Gasto)</option>
                </select>
                @error('type')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="modal_title" class="block text-sm font-medium text-slate-700">Título</label>
                <input
                    id="modal_title"
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="Ex.: Salário, Mercado"
                    required
                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500/20"
                >
                @error('title')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="modal_amount" class="block text-sm font-medium text-slate-700">Valor (R$)</label>
                <input
                    id="modal_amount"
                    type="number"
                    name="amount"
                    step="0.01"
                    min="0.01"
                    max="9999999999999.99"
                    value="{{ old('amount') }}"
                    placeholder="0,00"
                    required
                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500/20"
                >
                @error('amount')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button
                    type="button"
                    id="btnCancelModal"
                    class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-200"
                >
                    Cancelar
                </button>

                <button
                    type="submit"
                    id="modalSubmitBtn"
                    class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700"
                >
                    Salvar ganho
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal de Confirmação de Exclusão --}}
<div
    id="deleteModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-[1px]"
    role="dialog"
    aria-modal="true"
    aria-labelledby="deleteModalHeading"
>
    <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl ring-1 ring-slate-200">
        <p id="deleteModalHeading" class="text-base font-medium text-slate-900">
            Tem certeza que quer excluir este item?
        </p>

        <form id="deleteTransactionForm" method="POST" class="mt-6 flex justify-end gap-2">
            @csrf
            @method('DELETE')

            <button
                type="button"
                id="btnCancelDelete"
                class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-200"
            >
                Cancelar
            </button>

            <button
                type="submit"
                class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-rose-700"
            >
                Sim, excluir
            </button>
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

    const formatBRL = (value) => new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    }).format(value);

    // Controle do Modal compartilhado (Cadastro e Edição)
    const transactionModal = document.getElementById('transactionModal');
    const transactionForm = document.getElementById('transactionForm');
    const modalHeading = document.getElementById('modalHeading');
    const modalMethodInput = document.getElementById('modal_method');
    const modalDateInput = document.getElementById('modal_date');
    const modalTypeWrapper = document.getElementById('modalTypeWrapper');
    const modalTypeInput = document.getElementById('modal_type');
    const modalTitleInput = document.getElementById('modal_title');
    const modalAmountInput = document.getElementById('modal_amount');
    const modalSubmitBtn = document.getElementById('modalSubmitBtn');
    const btnOpenGanhos = document.getElementById('btnOpenGanhos');
    const btnOpenGastos = document.getElementById('btnOpenGastos');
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

        if (!preserveValues) {
            modalTitleInput.value = '';
            modalAmountInput.value = '';
        }

        if (type === 'entrada') {
            modalHeading.textContent = 'Cadastrar Ganhos';
            modalTitleInput.placeholder = 'Ex.: Salário, Freelance';
            modalSubmitBtn.textContent = 'Salvar ganho';
            modalSubmitBtn.className = 'rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700';
        } else {
            modalHeading.textContent = 'Cadastrar Gastos';
            modalTitleInput.placeholder = 'Ex.: Mercado, Aluguel';
            modalSubmitBtn.textContent = 'Salvar gasto';
            modalSubmitBtn.className = 'rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-rose-700';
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

        modalHeading.textContent = 'Editar movimentação';
        modalTitleInput.placeholder = 'Ex.: Salário, Mercado';
        modalSubmitBtn.textContent = 'Salvar alterações';
        modalSubmitBtn.className = 'rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800';

        showModal();
    };

    btnOpenGanhos.addEventListener('click', () => openCreateModal('entrada'));
    btnOpenGastos.addEventListener('click', () => openCreateModal('saida'));
    btnCloseModal.addEventListener('click', closeTransactionModal);
    btnCancelModal.addEventListener('click', closeTransactionModal);
    btnCancelDelete.addEventListener('click', closeDeleteModal);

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

    // Gráfico de Evolução do Saldo + Caixinha de Editar/Excluir
    const canvas = document.getElementById('financeChart');

    if (canvas) {
        const chartPoints = @json($chartPoints);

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