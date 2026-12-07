<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function store(Request $request): RedirectResponse|JsonResponse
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

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Movimentação cadastrada com sucesso.']);
        }

        return redirect()->route('dashboard')->with('success', 'Movimentação cadastrada com sucesso.');
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse|JsonResponse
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

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Movimentação atualizada com sucesso.']);
        }

        return back()->with('success', 'Movimentação atualizada com sucesso.');
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse|JsonResponse
    {
        abort_if($transaction->user_id !== $request->user()->id, 403);

        $transaction->delete();

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Movimentação excluída com sucesso.']);
        }

        return back()->with('success', 'Movimentação excluída com sucesso.');
    }
}