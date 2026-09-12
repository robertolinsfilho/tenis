<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('store.name').' — '.config('store.tagline'))</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Oswald', 'sans-serif'],
                        sans: ['"DM Sans"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        ink: '#000000',
                        gold: '#B2A12E',
                        'gold-dark': '#8F821F',
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .marquee { animation: marquee 28s linear infinite; }
        @keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }
        input:not([type="radio"]):not([type="checkbox"]):not([type="hidden"]),
        select, textarea {
            background: #ffffff;
            border: 1px solid rgba(178, 161, 46, 0.55);
            color: #111;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #B2A12E;
        }
        option { background: #fff; color: #111; }
        .hero-band {
            width: 100%;
            background: #ffffff;
            position: relative;
        }
        .hero-band::before,
        .hero-band::after {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            width: 88px;
            z-index: 2;
            pointer-events: none;
        }
        .hero-band::before {
            left: 0;
            background: linear-gradient(to right, #ffffff 0%, rgba(255,255,255,.85) 35%, transparent 100%);
        }
        .hero-band::after {
            right: 0;
            background: linear-gradient(to left, #ffffff 0%, rgba(255,255,255,.85) 35%, transparent 100%);
        }
        @@media (min-width: 768px) {
            .hero-band::before,
            .hero-band::after { width: 140px; }
        }
        .hero-track { animation: heroRtl 28s linear infinite; }
        .hero-track:hover { animation-play-state: paused; }
        @@keyframes heroRtl { from { transform: translateX(0); } to { transform: translateX(-50%); } }
        .hero-slide {
            width: min(280px, 70vw);
            height: 240px;
            margin-right: 8px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .hero-slide img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            background: #ffffff;
        }
        @@media (min-width: 768px) {
            .hero-slide { width: 420px; height: 340px; margin-right: 12px; }
        }
    </style>
</head>
<body class="bg-white text-ink font-sans antialiased" x-data="{ cartOpen: false, menuOpen: false, searchOpen: false }">
    <div class="bg-gold text-black text-[11px] tracking-[0.18em] uppercase overflow-hidden font-semibold">
        <div class="flex w-max marquee py-2">
            @for ($i = 0; $i < 8; $i++)
                <span class="px-8">5% OFF no Pix</span>
                <span class="px-8">5x sem juros ou em até 12x</span>
                <span class="px-8">Frete grátis para todo o Brasil</span>
            @endfor
        </div>
    </div>

    <header class="sticky top-0 z-40 bg-black text-white backdrop-blur border-b border-gold/30">
        <div class="border-b border-gold/20">
            <div class="max-w-[1400px] mx-auto px-4 h-9 flex items-center justify-between gap-3 text-[11px] sm:text-xs">
                <div class="flex items-center gap-4 sm:gap-8 min-w-0">
                    <a href="https://wa.me/{{ store_whatsapp() }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 hover:text-gold shrink-0">
                        <svg class="w-3.5 h-3.5 text-gold" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M20.5 3.5A11 11 0 0 0 2.1 17.7L1 23l5.4-1.1A11 11 0 0 0 20.5 3.5Zm-8.5 17a9 9 0 0 1-4.6-1.3l-.3-.2-3.2.7.7-3.1-.2-.3A9 9 0 1 1 12 20.5Zm5-6.7c-.3-.1-1.6-.8-1.8-.9s-.4-.1-.6.1-.7.9-.8 1-.3.2-.6.1a7.4 7.4 0 0 1-2.2-1.4 8.2 8.2 0 0 1-1.5-1.9c-.2-.3 0-.4.1-.6l.4-.5.1-.3c0-.1 0-.3-.1-.4s-.6-1.4-.8-1.9-.4-.4-.6-.4h-.5c-.2 0-.4.1-.6.3s-.8.8-.8 1.9.8 2.2.9 2.3a10 10 0 0 0 3.6 3.4c1.4.7 1.9.8 2.6.7.4-.1 1.6-.6 1.8-1.3s.2-1.1.2-1.2-.2-.2-.5-.3Z"/>
                        </svg>
                        <span class="hidden sm:inline font-medium">WhatsApp</span>
                        <span>{{ store_whatsapp_display() }}</span>
                    </a>
                    <a href="mailto:{{ config('store.email') }}" class="inline-flex items-center gap-1.5 hover:text-gold min-w-0">
                        <svg class="w-3.5 h-3.5 text-gold shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-width="1.6" d="M4 6h16v12H4V6Zm0 0 8 7 8-7"/>
                        </svg>
                        <span class="truncate">{{ config('store.email') }}</span>
                    </a>
                </div>
                <a href="https://instagram.com/{{ str_replace(chr(64), '', (string) config('store.instagram')) }}" target="_blank" rel="noopener" class="hover:text-gold shrink-0" aria-label="Instagram">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3.5" y="3.5" width="17" height="17" rx="5" stroke-width="1.6"/>
                        <circle cx="12" cy="12" r="3.4" stroke-width="1.6"/>
                        <circle cx="17.2" cy="6.8" r=".8" fill="currentColor" stroke="none"/>
                    </svg>
                </a>
            </div>
        </div>
        <div class="max-w-[1400px] mx-auto px-4 h-20 flex items-center gap-4">
            <button class="lg:hidden p-2" @click="menuOpen = true" aria-label="Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.6" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>

            <a href="{{ route('home') }}" class="shrink-0">
                <img src="{{ asset('images/logo.png') }}" alt="{{ config('store.name') }}" class="h-14 w-auto">
            </a>

            <nav class="hidden lg:flex items-center gap-6 mx-auto text-[13px] font-medium">
                @foreach ($storeNav as $item)
                    <div class="relative group">
                        <a href="{{ route('collection.show', $item['handle']) }}" class="hover:text-gold py-6 inline-block">{{ $item['title'] }}</a>
                        @if (!empty($item['children']))
                            <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition absolute left-0 top-full bg-black border border-gold/30 shadow-xl min-w-56 py-2 z-50">
                                @foreach ($item['children'] as $child)
                                    <div class="relative">
                                        <a href="{{ route('collection.show', $child['handle']) }}" class="block px-4 py-2 hover:bg-gold hover:text-black">{{ $child['title'] }}</a>
                                        @if (!empty($child['children']))
                                            <div class="pl-4 pb-2">
                                                @foreach ($child['children'] as $grand)
                                                    <a href="{{ route('collection.show', $grand['handle']) }}" class="block px-4 py-1.5 text-white/60 hover:text-gold">{{ $grand['title'] }}</a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
                <a href="{{ route('track') }}" class="hover:text-gold">Rastreamento</a>
            </nav>

            <div class="ml-auto flex items-center gap-1">
                <button class="p-2 hover:text-gold" @click="searchOpen = !searchOpen" aria-label="Buscar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.6" d="m21 21-4.3-4.3M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
                </button>
                <a href="{{ auth()->check() ? route('account') : route('login') }}" class="p-2 hover:text-gold" aria-label="Conta">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.6" d="M20 21a8 8 0 1 0-16 0M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/></svg>
                </a>
                <a href="{{ route('wishlist.index') }}" class="p-2 relative hover:text-gold" aria-label="Lista de desejos">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.6" d="M12 21s-7-4.4-7-10a4 4 0 0 1 7-2 4 4 0 0 1 7 2c0 5.6-7 10-7 10Z"/></svg>
                    @if ($wishlistCount)
                        <span class="absolute top-0.5 right-0.5 min-w-4 h-4 px-1 rounded-full bg-gold text-black text-[10px] flex items-center justify-center">{{ $wishlistCount }}</span>
                    @endif
                </a>
                <button class="p-2 relative hover:text-gold" @click="cartOpen = true" aria-label="Carrinho">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.6" d="M6 7h15l-1.5 9h-12L6 7Zm0 0L5 4H2M9 20a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm9 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/></svg>
                    @if ($cartCount)
                        <span class="absolute top-0.5 right-0.5 min-w-4 h-4 px-1 rounded-full bg-gold text-black text-[10px] flex items-center justify-center">{{ $cartCount }}</span>
                    @endif
                </button>
            </div>
        </div>

        <form x-show="searchOpen" x-cloak x-transition action="{{ route('search') }}" method="get" class="border-t border-gold/30 px-4 py-3 bg-black">
            <div class="max-w-[1400px] mx-auto flex gap-2">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Estou procurando por…" autofocus
                    class="w-full px-4 py-3">
                <button class="bg-gold text-black px-5 text-sm uppercase tracking-wide font-semibold">Buscar</button>
            </div>
        </form>
    </header>

    <div x-show="menuOpen" x-cloak class="fixed inset-0 z-50 lg:hidden">
        <div class="absolute inset-0 bg-black/70" @click="menuOpen = false"></div>
        <aside class="absolute left-0 top-0 h-full w-[84%] max-w-sm bg-black border-r border-gold/30 overflow-y-auto p-5">
            <div class="flex items-center justify-between mb-6">
                <img src="{{ asset('images/logo.png') }}" alt="{{ config('store.name') }}" class="h-12 w-auto">
                <button class="text-gold" @click="menuOpen = false">Fechar</button>
            </div>
            <nav class="space-y-3 text-sm font-medium">
                @foreach ($storeNav as $item)
                    <div>
                        <a href="{{ route('collection.show', $item['handle']) }}" class="block py-1 hover:text-gold">{{ $item['title'] }}</a>
                        @if (!empty($item['children']))
                            <div class="pl-3 text-white/60 space-y-1 mt-1">
                                @foreach ($item['children'] as $child)
                                    <a href="{{ route('collection.show', $child['handle']) }}" class="block py-1 hover:text-gold">{{ $child['title'] }}</a>
                                    @if (!empty($child['children']))
                                        <div class="pl-3 space-y-1">
                                            @foreach ($child['children'] as $grand)
                                                <a href="{{ route('collection.show', $grand['handle']) }}" class="block py-1 text-white/40 hover:text-gold">{{ $grand['title'] }}</a>
                                            @endforeach
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
                <a href="{{ route('track') }}" class="block py-1 hover:text-gold">Rastreamento</a>
                <a href="{{ route('wishlist.index') }}" class="block py-1 hover:text-gold">Lista de desejos</a>
                <a href="{{ auth()->check() ? route('account') : route('login') }}" class="block py-1 hover:text-gold">Entrar / Cadastrar</a>
            </nav>
        </aside>
    </div>

    <div x-show="cartOpen" x-cloak class="fixed inset-0 z-50">
        <div class="absolute inset-0 bg-black/70" @click="cartOpen = false"></div>
        <aside class="absolute right-0 top-0 h-full w-full max-w-md bg-black border-l border-gold/30 flex flex-col">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gold/30">
                <h2 class="font-display text-2xl tracking-wide">Carrinho ({{ $cartCount }})</h2>
                <button class="text-gold" @click="cartOpen = false">Fechar</button>
            </div>
            <div class="flex-1 overflow-y-auto p-5 space-y-4">
                @forelse ($cartItems as $item)
                    <div class="flex gap-3">
                        <img src="{{ $item['product']->coverUrl() }}" alt="" class="w-20 h-20 object-contain bg-neutral-100 p-1">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium leading-snug">{{ $item['product']->title }}</p>
                            <p class="text-xs text-white/50 mt-1">Tam. {{ $item['variant']->sizeLabel() }} · {{ $item['qty'] }} un.</p>
                            <p class="text-sm mt-1 text-gold">{{ brl($item['subtotal']) }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-white/50">Seu carrinho está vazio no momento.</p>
                    <a href="{{ route('home') }}" class="inline-block mt-3 text-gold underline">Continuar comprando</a>
                @endforelse
            </div>
            @if ($cartCount)
                <div class="border-t border-gold/30 p-5 space-y-3">
                    <div class="flex justify-between text-sm">
                        <span>Subtotal</span>
                        <span class="text-gold">{{ brl($cartSubtotal) }}</span>
                    </div>
                    <p class="text-xs text-white/50">{{ brl(pix_price($cartSubtotal)) }} no Pix</p>
                    <a href="{{ route('cart.index') }}" class="block text-center bg-gold text-black py-3 text-sm tracking-wide uppercase font-semibold">Ver carrinho</a>
                    <a href="{{ route('checkout.create') }}" class="block text-center border border-gold text-gold py-3 text-sm tracking-wide uppercase">Finalizar</a>
                </div>
            @endif
        </aside>
    </div>

    @if (session('success') || session('error'))
        <div class="max-w-[1400px] mx-auto px-4 pt-4">
            @if (session('success'))
                <div class="bg-gold/10 text-gold-dark border border-gold/40 px-4 py-3 text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="bg-red-50 text-red-800 border border-red-200 px-4 py-3 text-sm">{{ session('error') }}</div>
            @endif
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <section class="border-t border-gold/25 mt-16 bg-white">
        <div class="max-w-[1400px] mx-auto px-4 py-10 grid sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm">
            <div>
                <p class="font-semibold text-gold">Frete grátis</p>
                <p class="text-neutral-500 mt-1">Frete com rastreio para todo o Brasil.</p>
            </div>
            <div>
                <p class="font-semibold text-gold">5x sem juros ou até 12x</p>
                <p class="text-neutral-500 mt-1">Parcele no cartão ou pague no Pix com 5% OFF.</p>
            </div>
            <div>
                <p class="font-semibold text-gold">Trocas sem complicação</p>
                <p class="text-neutral-500 mt-1">7 dias para solicitar troca ou devolução.</p>
            </div>
            <div>
                <p class="font-semibold text-gold">Compra protegida</p>
                <p class="text-neutral-500 mt-1">Seus dados ficam seguros do início ao fim.</p>
            </div>
        </div>
    </section>

    <footer class="bg-black border-t border-gold/30">
        <div class="max-w-[1400px] mx-auto px-4 py-12 grid md:grid-cols-4 gap-8 text-sm">
            <div>
                <img src="{{ asset('images/logo.png') }}" alt="{{ config('store.name') }}" class="h-16 w-auto">
                <p class="text-white/50 mt-3">Importados selecionados, Pix com desconto e envio para todo o Brasil.</p>
            </div>
            <div>
                <p class="font-semibold mb-3 text-gold">Categorias</p>
                <div class="space-y-2 text-white/60">
                    <a href="{{ route('collection.show', 'nike') }}" class="block hover:text-gold">Nike</a>
                    <a href="{{ route('collection.show', 'jordan') }}" class="block hover:text-gold">Jordan</a>
                    <a href="{{ route('collection.show', 'adidas') }}" class="block hover:text-gold">Adidas</a>
                    <a href="{{ route('collection.show', 'new-balance') }}" class="block hover:text-gold">New Balance</a>
                </div>
            </div>
            <div>
                <p class="font-semibold mb-3 text-gold">Ajuda</p>
                <div class="space-y-2 text-white/60">
                    <a href="{{ route('track') }}" class="block hover:text-gold">Rastrear pedido</a>
                    <a href="{{ route('faq') }}" class="block hover:text-gold">Perguntas frequentes</a>
                    <a href="{{ route('about') }}" class="block hover:text-gold">Sobre a loja</a>
                    <a href="{{ route('login') }}" class="block hover:text-gold">Entrar / Cadastrar</a>
                </div>
            </div>
            <div>
                <p class="font-semibold mb-3 text-gold">Contato</p>
                <p class="text-white/60">{{ config('store.email') }}</p>
                <p class="text-white/60 mt-1">{{ config('store.instagram') }}</p>
            </div>
        </div>
        <div class="border-t border-gold/30 px-4 py-4 text-xs text-white/40 text-center">
            © {{ date('Y') }} {{ config('store.name') }} · Pix · Visa · Mastercard · Elo
        </div>
    </footer>
</body>
</html>
