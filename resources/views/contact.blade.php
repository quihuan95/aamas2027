@extends('layouts.app')

@section('title', 'Contact - ICDSAIA 2026')

@section('content')
<section class="bg-white py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-8">Contact Us</h1>
        <div class="bg-background-off rounded-xl p-8">
            <div class="space-y-6">
                <div class="flex items-start gap-4">
                    <span class="material-symbols-outlined text-primary text-2xl">mail</span>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Email</h3>
                        <p class="text-gray-600">info@icdsaia2026.org</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <span class="material-symbols-outlined text-primary text-2xl">location_on</span>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Location</h3>
                        <p class="text-gray-600">Vietnam</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection


