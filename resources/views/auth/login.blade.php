@extends('layouts.store')

@section('title', 'Entrar — '.config('store.name'))

@section('content')
    <div class="max-w-md mx-auto px-4 py-12">
        <h1 class="font-display text-5xl">Entrar</h1>
        <form action="{{ route('login') }}" method="post" class="mt-8 space-y-4">
            @csrf
            <label class="text-sm block">E-mail
                <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full border px-3 py-2">
            </label>
            <label class="text-sm block">Senha
                <input type="password" name="password" required class="mt-1 w-full border px-3 py-2">
            </label>
            @error('email') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" value="1">
                Lembrar de mim
            </label>
            <button class="w-full bg-gold text-black py-3 uppercase tracking-wide text-sm font-semibold">Entrar</button>
        </form>
        <p class="text-sm mt-4">Não tem conta? <a href="{{ route('register') }}" class="underline">Cadastre-se</a></p>
        <p class="text-sm mt-2"><a href="{{ route('password.request') }}" class="underline">Esqueci minha senha</a></p>
        <p class="text-xs text-neutral-500 mt-3">Demo: demo@kicks.test / password</p>
    </div>
@endsection
