@extends('layouts.app')
@php($content = $entry[app()->getLocale()])

@section('title', $content[0].' · AAMAS 2027')

@section('content')
<article class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <h1 class="mb-6 text-4xl font-bold">{{ $content[0] }}</h1>
    @isset($entry['view'])
        @include($entry['view'])
    @endisset
    @if (!empty($content[1]))
        <p class="leading-relaxed text-gray-700">{{ $content[1] }}</p>
    @endif
</article>
@endsection
