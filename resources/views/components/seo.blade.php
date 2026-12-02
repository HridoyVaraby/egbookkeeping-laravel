@props([
    'title' => 'Expert Bookkeeping Services for Law Firms & Small Businesses',
    'description' => 'EG Bookkeeping LLC offers professional, accurate, and reliable bookkeeping solutions tailored for law firms and real estate professionals.',
    'image' => asset('ograph.png'),
    'url' => null,
    'type' => 'website',
    'article' => null,
    'keywords' => 'bookkeeping, law firm bookkeeping, real estate bookkeeping, QuickBooks Online, Xero, financial reporting',
])

@php
    $fullTitle = str_contains($title, 'EG Bookkeeping LLC') ? $title : "{$title} | EG Bookkeeping LLC";
    $appUrl = rtrim((string) config('app.url', url('/')), '/');
    $parsedAppUrl = parse_url($appUrl);
    $canonicalScheme = $parsedAppUrl['scheme'] ?? request()->getScheme();
    $canonicalHost = $parsedAppUrl['host'] ?? request()->getHost();
    if (str_starts_with(strtolower($canonicalHost), 'www.')) {
        $canonicalHost = substr($canonicalHost, 4);
    }
    $canonicalPort = isset($parsedAppUrl['port']) ? ':' . $parsedAppUrl['port'] : '';
    $requestPath = '/' . ltrim(request()->path(), '/');
    $canonicalUrl = $url ?: ($canonicalScheme . '://' . $canonicalHost . $canonicalPort . ($requestPath === '/' ? '' : $requestPath));
@endphp

<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $description }}">
<meta name="keywords" content="{{ $keywords }}">
<link rel="canonical" href="{{ $canonicalUrl }}">

{{-- Open Graph / Facebook --}}
<meta property="og:type" content="{{ $type }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ $image }}">
<meta property="og:site_name" content="EG Bookkeeping LLC">
<meta property="og:locale" content="en_US">

{{-- Twitter --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:url" content="{{ $canonicalUrl }}">
<meta name="twitter:title" content="{{ $fullTitle }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $image }}">

{{-- Article-specific OG tags for blog posts --}}
@if($article)
<meta property="article:published_time" content="{{ $article['published_time'] ?? '' }}">
<meta property="article:modified_time" content="{{ $article['modified_time'] ?? '' }}">
<meta property="article:author" content="{{ $article['author'] ?? 'EGBookkeeping' }}">
@if(isset($article['section']))
<meta property="article:section" content="{{ $article['section'] }}">
@endif
@endif
