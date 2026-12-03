@props(['src', 'alt' => '', 'seed' => null])
@php($fallback = 'https://picsum.photos/seed/'.($seed ?? \Illuminate\Support\Str::slug($alt ?: 'hiturkiye')).'/1200/800')
<img src="{{ $src }}" alt="{{ $alt }}" onerror="this.onerror=null;this.src='{{ $fallback }}';" {{ $attributes->merge(['loading' => 'lazy', 'decoding' => 'async']) }}>
