@extends('layouts.app')
@php($content = $entry[app()->getLocale()])

@section('title', $content[0].' · AAMAS 2027')

@section('content')
<article class="card guide-article">
    <h1>{{ $content[0] }}</h1>
    @if(isset($entry['view']) && (config('aamas.registration_open') || str_starts_with($entry['view'], 'information.')))
        @include($entry['view'])
    @endif
    @if (!empty($content[1]))
        <p>{{ $content[1] }}</p>
    @endif
</article>
@endsection
