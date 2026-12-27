{{--
    Badge status. Dipakai: <x-badge status="available" /> atau <x-badge status="out_of_stock" />
    Nilai status sama dengan nilai di database: available, out_of_stock, draft (+ "featured" untuk produk unggulan).
--}}
@props(['status' => 'available'])

@php
    $styles = [
        'available' => ['bg-status-available text-on-status-available', 'Tersedia'],
        'out_of_stock' => ['bg-status-soldout text-on-status-soldout', 'Habis'],
        'draft' => ['bg-status-draft text-on-status-draft', 'Draft'],
        'featured' => ['bg-accent text-on-accent', 'Unggulan'],
    ];

    [$color, $label] = $styles[$status] ?? $styles['draft'];
@endphp

<span role="status" {{ $attributes->merge(['class' => "inline-flex items-center gap-1 px-3 py-1 rounded-full font-label text-label-sm $color"]) }}>
    @if ($status === 'featured')
        <span class="material-symbols-outlined text-label-sm" aria-hidden="true">star</span>
    @endif
    {{ $slot->isEmpty() ? $label : $slot }}
</span>
