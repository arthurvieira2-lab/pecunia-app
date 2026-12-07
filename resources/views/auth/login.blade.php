@extends('layouts.app')

@section('title', 'Login - Pecunia APP')

@section('content')
<div class="mx-auto grid min-h-screen max-w-[1100px] items-center gap-10 px-5 py-10 md:grid-cols-2">
    {{-- Marca --}}
    <div class="rise text-center md:text-left" style="--i:0">
        <img src="{{ asset('logo.webp') }}" alt="Pecunia" class="mx-auto h-40 w-40 drop-shadow-[0_24px_30px_rgba(0,0,0,.35)] md:mx-0 md:h-56 md:w-56">
        <h1 class="display mt-6 text-5xl font-extrabold leading-none md:text-6xl">Pecunia</h1>
        <p class="mt-4 max-w-sm text-base text-slate-600 md:text-lg">Seu dinheiro, sem mistério. Veja a saúde das suas finanças mudar de cor em tempo real.</p>
    </div>

    {{-- Formulário --}}
    <div class="glass rise p-8 md:p-10" style="--i:1">
        <p class="eyebrow">Bem-vindo de volta</p>
        <h2 class="display mt-3 text-3xl font-bold">Entrar</h2>
        <p class="mt-2 text-sm text-slate-600">Entre para gerenciar suas finanças</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
            @csrf

            <div class="field">
                <label for="email">E-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <p class="err">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="password">Senha</label>
                <input id="password" type="password" name="password" required>
                @error('password')
                    <p class="err">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-gold w-full">Entrar</button>
        </form>

        <p class="mt-7 text-center text-sm text-slate-600">
            Não tem uma conta?
            <a href="{{ route('register') }}" class="font-bold text-slate-900 underline decoration-[#d4af37] decoration-2 underline-offset-4 hover:bg-[#d4af37]/20">
                Cadastre-se
            </a>
        </p>
    </div>
</div>
@endsection
