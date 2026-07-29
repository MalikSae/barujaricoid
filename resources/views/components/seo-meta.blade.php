@props([
    'title',
    'description' => null,
    'canonicalUrl',
    'ogImage' => null,
    'ogType' => 'website',
])

@php
    $metaTitle = $title;
    $metaDescription = $description ?? 'Barujari adalah air mineral alami yang bersumber dari mata air urat Gunung Rinjani, Lombok. Pesan sekarang, antar ke rumah Anda.';
    $metaOgImage = $ogImage ? (str_starts_with($ogImage, 'http') ? $ogImage : asset('storage/' . $ogImage)) : asset('images/hero.jpg');
@endphp

<title>{{ $metaTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
<link rel="canonical" href="{{ $canonicalUrl }}">

{{-- Open Graph --}}
<meta property="og:title" content="{{ $metaTitle }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:image" content="{{ $metaOgImage }}">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:url" content="{{ $canonicalUrl }}">

{{-- Twitter Card --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $metaTitle }}">
<meta name="twitter:description" content="{{ $metaDescription }}">
<meta name="twitter:image" content="{{ $metaOgImage }}">
