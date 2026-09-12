@php
    $compact = $compact ?? false;
    $inWishlist = in_array($product->id, $wishlistIds ?? [], true);
@endphp
<article class="group">
    <a href="{{ route('product.show', $product->handle) }}" class="block relative bg-neutral-100 aspect-square overflow-hidden border border-neutral-200">
        @if ($product->coverUrl())
            <img src="{{ $product->coverUrl() }}" alt="{{ $product->title }}" class="w-full h-full object-contain p-3">
        @endif
        @if ($product->discountPercent())
            <span class="absolute top-2 left-2 bg-gold text-black text-[11px] font-semibold px-2 py-1">-{{ $product->discountPercent() }}%</span>
        @elseif ($product->isReadyToShip())
            <span class="absolute top-2 left-2 bg-black text-gold text-[11px] font-semibold px-2 py-1">Pronta entrega</span>
        @elseif ($product->isNew())
            <span class="absolute top-2 left-2 bg-gold text-black text-[11px] font-semibold px-2 py-1">Novo</span>
        @endif
    </a>
    <form action="{{ route('wishlist.toggle') }}" method="post" class="mt-2">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <button class="text-[11px] uppercase tracking-wide text-neutral-400 hover:text-gold">
            {{ $inWishlist ? 'Remover da lista' : 'Adicionar à lista' }}
        </button>
    </form>
    <a href="{{ route('product.show', $product->handle) }}" class="block mt-1">
        <h3 class="text-sm font-medium leading-snug {{ $compact ? 'line-clamp-2 min-h-10' : '' }}">{{ $product->title }}</h3>
        <div class="mt-2 text-sm">
            @if ($product->compare_at && $product->compare_at > $product->price)
                <p class="text-neutral-400 line-through text-xs">{{ brl($product->compare_at) }}</p>
            @endif
            <p class="font-semibold">{{ brl($product->price) }}</p>
            <p class="text-xs text-neutral-500 mt-0.5">
                {{ brl($product->pixPrice()) }} no <strong class="text-gold-dark">pix</strong>
                ou <strong>5x</strong> de <strong>{{ brl($product->installment()) }}</strong> sem juros
                <span class="block">ou em até 12x</span>
            </p>
        </div>
    </a>
</article>
