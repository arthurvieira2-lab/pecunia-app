<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'type' => ['required', 'in:entrada,saida'],
            'date' => ['required', 'date'],
            'category' => ['nullable', 'string', 'max:255'],
        ]);

        $request->user()->transactions()->create($validated);

        return redirect()->route('dashboard')->with('success', 'Movimentação cadastrada com sucesso.');
    }
}