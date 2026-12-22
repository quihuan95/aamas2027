@extends('layouts.app')

@section('content')
<article class="card conference-home">
  <h1>AAMAS 2027</h1>
  <p>{{ __('The 26th International Conference on Autonomous Agents and Multiagent Systems') }} ·
    {{ __('3–7 May 2027') }} · {{ __('JW Marriott Hotel Hanoi, Vietnam') }}</p>
  <x-conference-information />
</article>
@endsection
