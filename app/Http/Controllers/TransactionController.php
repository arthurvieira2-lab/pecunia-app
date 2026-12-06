<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'type' => ['required', 'in:entrada,saida'],
            'date' => ['required', 'date'],
        ], [
            'amount.min' => 'O valor mínimo permitido é R$ 0,01.',
            'amount.max' => 'O valor máximo permitido é R$ 9.999.999.999.999,99.',
        ]);

        $request->user()->transactions()->create($validated);

        return redirect()->route('dashboard')->with('success', 'Movimentação cadastrada com sucesso.');
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_if($transaction->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'type' => ['required', 'in:entrada,saida'],
            'date' => ['required', 'date'],
        ], [
            'amount.min' => 'O valor mínimo permitido é R$ 0,01.',
            'amount.max' => 'O valor máximo permitido é R$ 9.999.999.999.999,99.',
        ]);

        $transaction->update($validated);

        return back()->with('success', 'Movimentação atualizada com sucesso.');
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_if($transaction->user_id !== $request->user()->id, 403);

        $transaction->delete();

        return back()->with('success', 'Movimentação excluída com sucesso.');
    }
}