@extends('layouts.store')

@section('title', 'Esqueci a senha — '.config('store.name'))

@section('content')
    <div class="max-w-md mx-auto px-4 py-12">
        <h1 class="font-display text-5xl">Esqueci a senha</h1>
        <form action="{{ route('password.email') }}" method="post" class="mt-8 space-y-4">
            @csrf
            <label class="text-sm block">E-mail
                <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full border px-3 py-2">
            </label>
            @error('email') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            <button class="w-full bg-gold text-black py-3 uppercase tracking-wide text-sm font-semibold">Enviar link</button>
        </form>
        @if (session('reset_url'))
            <p class="text-sm mt-4">Ambiente local: <a href="{{ session('reset_url') }}" class="underline">redefinir senha agora</a></p>
        @endif
        <p class="text-sm mt-4"><a href="{{ route('login') }}" class="underline">Voltar ao login</a></p>
    </div>
@endsection
