@extends('layouts.app')

@section('title', 'Register - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold text-gray-900 mb-8">Registration</h1>
      <div class="bg-background-off mx-auto rounded-xl p-8 max-w-2xl text-center">
        <span class="material-symbols-outlined text-5xl text-primary mb-4">edit_calendar</span>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Delegate Registration</h2>
        <p class="text-gray-600 leading-relaxed">
          Online registration for delegates will be available here soon. Please check back later or refer to the <a
            href="{{ route('registration.fees') }}" class="text-primary hover:text-primary-dark font-medium">Registration
            Fees</a> page for current information.
        </p>
      </div>
    </div>
  </section>
@endsection