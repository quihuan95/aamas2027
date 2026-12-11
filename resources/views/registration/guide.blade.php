@extends('layouts.delegate')
@php($content = $entry[app()->getLocale()])

@section('title', $content[0].' · AAMAS 2027')

@section('content')
<div class="wrap guide-wrap"><article class="card guide-article">
    <h1 class="mb-6 text-4xl font-bold">{{ $content[0] }}</h1>
    @isset($entry['view'])
        @include($entry['view'])
    @endisset
    @if (!empty($content[1]))
        <p class="leading-relaxed text-gray-700">{{ $content[1] }}</p>
    @endif
</article></div>
@endsection
