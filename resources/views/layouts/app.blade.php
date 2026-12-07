<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Conference information and delegate registration for AAMAS 2027 in Hanoi.">
  <title>@yield('title', 'AAMAS 2027 · Hanoi')</title>
  <link rel="preload" href="{{ asset('landing/assets/geist.woff2') }}" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="{{ asset('landing/palette.css') }}">
  <link rel="stylesheet" href="{{ asset('landing/common.css') }}">
  <link rel="stylesheet" href="{{ asset('landing/hero.css') }}">
  <link rel="stylesheet" href="{{ asset('landing/lower.css') }}">
  <script defer src="{{ asset('landing/hero.js') }}"></script>
  <script defer src="{{ asset('landing/lower.js') }}"></script>
  <link rel="stylesheet" href="{{ asset('landing/conference.css') }}">
  <script defer src="{{ asset('landing/registration.js') }}"></script>
</head>
<body>
<x-site-header />
<main @class(['conference-page' => !request()->routeIs('home')])>
  @yield('content')
</main>
<x-site-footer />
</body>
</html>
