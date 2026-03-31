<nav data-menu-location="{{ $location }}" data-menu-variant="{{ $variant }}">
    @if ($items !== [])
        <ul class="menu-builder-list">
            @foreach ($items as $item)
                @include('filament-menu-builder::components.partials.node', ['item' => $item])
            @endforeach
        </ul>
    @endif
</nav>
