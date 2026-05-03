@props([
    'title' => null,
    'description' => null,
    'post' => null,
    'type' => 'website'
])

@php
    $siteName = config('app.name', 'Laravel Blog');
    $fullTitle = $title ? "$title | $siteName" : $siteName;
    $desc = $description ?? ($post ? Str::limit(strip_tags($post->content), 160) : 'Premium Laravel Blog Platform');
    $url = url()->current();
    $image = asset('images/og-image.jpg');
@endphp

<meta name="title" content="{{ $fullTitle }}">
<meta name="description" content="{{ $desc }}">

<meta property="og:type" content="{{ $type }}">
<meta property="og:url" content="{{ $url }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $desc }}">
<meta property="og:image" content="{{ $image }}">

<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="{{ $url }}">
<meta property="twitter:title" content="{{ $fullTitle }}">
<meta property="twitter:description" content="{{ $desc }}">
<meta property="twitter:image" content="{{ $image }}">
