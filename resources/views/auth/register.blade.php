@extends('layouts.app')

@section('title', 'Cadastro - Pecunia APP')

@section('content')
<div class="mx-auto grid min-h-screen max-w-[1100px] items-center gap-10 px-5 py-10 md:grid-cols-2">
    {{-- Marca --}}
    <div class="rise text-center md:text-left" style="--i:0">
        <img src="{{ asset('logo.webp') }}" alt="Pecunia" class="mx-auto h-40 w-40 drop-shadow-[0_24px_30px_rgba(0,0,0,.35)] md:mx-0 md:h-56 md:w-56">
        <h1 class="display mt-6 text-5xl font-extrabold leading-none md:text-6xl">Pecunia</h1>
        <p class="mt-4 max-w-sm text-base text-slate-600 md:text-lg">Comece a controlar cada centavo. Leva menos de um minuto.</p>
    </div>

    {{-- Formulário --}}
    <div class="glass rise p-8 md:p-10" style="--i:1">
        <p class="eyebrow">Nova conta</p>
        <h2 class="display mt-3 text-3xl font-bold">Cadastro</h2>
        <p class="mt-2 text-sm text-slate-600">Crie sua conta para começar</p>

        <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-5">
            @csrf

            <div class="field">
                <label for="name">Nick</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
                @error('name')
                    <p class="err">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="email">E-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <p class="err">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="password">Senha</label>
                <input id="password" type="password" name="password" required minlength="6">
                @error('password')
                    <p class="err">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-gold w-full">Criar conta</button>
        </form>

        <p class="mt-7 text-center text-sm text-slate-600">
            Já possui uma conta?
            <a href="{{ route('login') }}" class="font-bold text-slate-900 underline decoration-[#d4af37] decoration-2 underline-offset-4 hover:bg-[#d4af37]/20">
                Faça login
            </a>
        </p>
    </div>
</div>
@endsection
