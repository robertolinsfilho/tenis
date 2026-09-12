@extends('layouts.store')

@section('title', 'Cadastrar — '.config('store.name'))

@section('content')
    <div class="max-w-md mx-auto px-4 py-12">
        <h1 class="font-display text-5xl">Cadastrar</h1>
        <form action="{{ route('register') }}" method="post" class="mt-8 space-y-4">
            @csrf
            <label class="text-sm block">Nome
                <input name="name" value="{{ old('name') }}" required class="mt-1 w-full border px-3 py-2">
            </label>
            <label class="text-sm block">E-mail
                <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full border px-3 py-2">
            </label>
            <label class="text-sm block">Telefone
                <input name="phone" value="{{ old('phone') }}" class="mt-1 w-full border px-3 py-2">
            </label>
            <label class="text-sm block">Senha
                <input type="password" name="password" required class="mt-1 w-full border px-3 py-2">
            </label>
            <label class="text-sm block">Confirmar senha
                <input type="password" name="password_confirmation" required class="mt-1 w-full border px-3 py-2">
            </label>
            @if ($errors->any())
                <p class="text-sm text-red-600">{{ $errors->first() }}</p>
            @endif
            <button class="w-full bg-gold text-black py-3 uppercase tracking-wide text-sm font-semibold">Criar conta</button>
        </form>
        <p class="text-sm mt-4">Já tem conta? <a href="{{ route('login') }}" class="underline">Entrar</a></p>
    </div>
@endsection
