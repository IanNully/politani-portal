{{--
    Input form dengan label, petunjuk, dan pesan galat di dekat input (PRD §B.3).
    Dipakai: <x-input name="name" label="Nama Produk" :value="$produk->nama ?? ''" />
    Atur :use-old="false" pada form edit bila ingin nilai kembali ke data awal saat validasi gagal.
--}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'useOld' => true, 'hint' => null, 'icon' => null])

@php
    $id = 'input-' . $name;
    $hasError = $errors->has($name);
    // Pada form edit, useOld=false mengembalikan nilai ke data awal database saat galat validasi.
    $nilai = $type === 'password'
        ? ''
        : ($useOld ? old($name, $value) : $value);
@endphp

<div class="flex flex-col gap-1.5">
    <label for="{{ $id }}" class="font-label text-label-lg text-on-surface">{{ $label }}</label>

    <div class="relative flex items-center">
        @if ($icon)
            <span class="material-symbols-outlined absolute left-3 text-on-surface-variant pointer-events-none" aria-hidden="true">{{ $icon }}</span>
        @endif
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ $nilai }}"
            @if ($hint || $hasError) aria-describedby="{{ $id }}-desc" @endif
            @if ($hasError) aria-invalid="true" @endif
            {{ $attributes->merge(['class' => 'w-full min-h-11 py-2.5 pr-3.5 rounded-lg bg-surface text-on-surface border font-body text-body-md placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none '
                . ($icon ? 'pl-10 ' : 'pl-3.5 ')
                . ($hasError ? 'border-danger' : 'border-outline')]) }}
        >
    </div>

    @if ($hasError)
        <p id="{{ $id }}-desc" class="font-body text-body-md text-danger">{{ $errors->first($name) }}</p>
    @elseif ($hint)
        <p id="{{ $id }}-desc" class="font-body text-body-md text-on-surface-variant">{{ $hint }}</p>
    @endif
</div>
