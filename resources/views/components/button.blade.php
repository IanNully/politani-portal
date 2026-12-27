{{--
    Tombol. Dipakai: <x-button>Simpan</x-button>
    <x-button variant="accent" href="/produk">Produk TEFA</x-button>
    Jika ada atribut `href`, tombol dirender sebagai tautan <a>; jika tidak, <button>.
--}}
@props(['variant' => 'primary', 'href' => null, 'type' => 'button'])

@php
    // Kelas dasar: tinggi minimal 44px (min-h-11) agar memenuhi target sentuh
    $base = 'inline-flex items-center justify-center gap-2 min-h-11 px-5 py-2.5 rounded-lg font-label text-label-lg '
          . 'focus-visible:outline-2 focus-visible:outline-offset-2 transition-colors duration-state-change ease-state-change cursor-pointer '
          . 'disabled:opacity-60 disabled:cursor-not-allowed';

    $variants = [
        'primary' => 'bg-primary text-on-primary hover:bg-secondary focus-visible:outline-primary',
        'secondary' => 'bg-surface text-primary border border-primary hover:bg-surface-variant focus-visible:outline-primary',
        'accent' => 'bg-accent text-on-accent hover:opacity-90 focus-visible:outline-accent',
        'whatsapp' => 'bg-whatsapp text-on-whatsapp hover:bg-secondary focus-visible:outline-whatsapp',
        'danger' => 'bg-danger text-on-danger hover:opacity-90 focus-visible:outline-danger',
    ];

    $class = $base . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $class]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $class]) }}>{{ $slot }}</button>
@endif
