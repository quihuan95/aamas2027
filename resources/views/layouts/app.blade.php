<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Conference information for AAMAS 2027 in Hanoi.">
  <title>@yield('title', 'AAMAS 2027 · Hanoi')</title>
  <link rel="preload" href="{{ asset('landing/assets/geist.woff2') }}" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="{{ asset('landing/conference.css') }}">
</head>
<body>
<x-site-header />
<main class="wrap">
  @yield('content')
</main>
<x-site-footer />
</body>
</html>
