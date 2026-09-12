@foreach ($items as $item)
    <div class="{{ $nested ?? false ? 'pl-3' : '' }}">
        <a href="{{ route('collection.show', $item['handle']) }}" class="{{ $class }}">{{ $item['title'] }}</a>
        @if (!empty($item['children']))
            @include('partials.nav-items', [
                'items' => $item['children'],
                'class' => $childClass ?? $class,
                'nested' => true,
            ])
        @endif
    </div>
@endforeach
