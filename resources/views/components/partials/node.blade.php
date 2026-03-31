@php
    $isMegaColumn = ($item['type'] ?? null) === 'mega_column' || ($item['display_mode'] ?? null) === 'column';
    $wrapperTag = $isMegaColumn ? 'div' : 'li';
    $wrapperClasses = trim('menu-builder-item '
        . ($isMegaColumn ? 'menu-builder-mega-column ' : '')
        . ($item['is_active'] ? 'is-active ' : '')
        . ($item['css_class'] ?? ''));
@endphp

<{{ $wrapperTag }} class="{{ $wrapperClasses }}"
    data-type="{{ $item['type'] }}"
    data-display-mode="{{ $item['display_mode'] }}">
    @if ($item['is_clickable'])
        <a href="{{ $item['url'] }}"
           @if ($item['open_in_new_tab']) target="_blank" rel="noopener noreferrer" @endif
           class="menu-builder-link {{ $item['is_current'] ? 'is-current' : '' }}">
            <span class="menu-builder-label">{{ $item['title'] }}</span>
            @if (filled($item['badge']))
                <span class="menu-builder-badge">{{ $item['badge'] }}</span>
            @endif
        </a>
    @else
        <span class="menu-builder-label menu-builder-label-static">{{ $item['title'] }}</span>
    @endif

    @if (filled($item['subtitle']))
        <span class="menu-builder-subtitle">{{ $item['subtitle'] }}</span>
    @endif

    @if ($item['has_children'])
        @php
            $isMegaMenu = ($item['display_mode'] ?? null) === 'mega_menu' || ($item['type'] ?? null) === 'mega_menu';
            $childrenTag = $isMegaMenu ? 'div' : 'ul';
            $columnCount = (int) ($item['settings']['columns'] ?? 0);
            $childrenClasses = trim('menu-builder-children '
                . ($isMegaMenu ? 'menu-builder-mega ' : '')
                . ($columnCount > 0 ? 'menu-builder-mega-columns-'.$columnCount : ''));
        @endphp

        <{{ $childrenTag }} class="{{ $childrenClasses }}">
            @foreach ($item['children'] as $child)
                @include('filament-menu-builder::components.partials.node', ['item' => $child])
            @endforeach
        </{{ $childrenTag }}>
    @endif
</{{ $wrapperTag }}>
