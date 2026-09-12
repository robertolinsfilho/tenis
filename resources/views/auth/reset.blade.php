@extends('layouts.store')

@section('title', 'Redefinir senha — '.config('store.name'))

@section('content')
    <div class="max-w-md mx-auto px-4 py-12">
        <h1 class="font-display text-5xl">Nova senha</h1>
        <form action="{{ route('password.update') }}" method="post" class="mt-8 space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <label class="text-sm block">E-mail
                <input type="email" name="email" value="{{ old('email', $email) }}" required class="mt-1 w-full border px-3 py-2">
            </label>
            <label class="text-sm block">Nova senha
                <input type="password" name="password" required class="mt-1 w-full border px-3 py-2">
            </label>
            <label class="text-sm block">Confirmar senha
                <input type="password" name="password_confirmation" required class="mt-1 w-full border px-3 py-2">
            </label>
            @if ($errors->any())
                <p class="text-sm text-red-600">{{ $errors->first() }}</p>
            @endif
            <button class="w-full bg-gold text-black py-3 uppercase tracking-wide text-sm font-semibold">Salvar senha</button>
        </form>
    </div>
@endsection
