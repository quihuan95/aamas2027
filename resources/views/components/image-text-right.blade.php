@props([
    'image' => '',
    'imageAlt' => '',
    'title' => '',
    'content' => '',
])

<div class="grid grid-cols-1 md:grid-cols-5 lg:grid-cols-2 gap-6 md:gap-8 mb-8 border-b border-gray-200 pb-8">
    <!-- Text Content - Left on desktop, above on mobile -->
    <div class="order-1 flex flex-col md:col-span-3 lg:col-span-1">
        @if($title)
            <h3 class="text-2xl font-bold text-gray-600 mb-4">{{ $title }}</h3>
        @endif
        <div class="text-lg text-gray-600 leading-relaxed">
            {!! $content !!}
        </div>
    </div>
    
    <!-- Image - Right on desktop, below on mobile -->
    <div class="order-2 md:col-span-2 lg:col-span-1">
        <img src="{{ $image }}" alt="{{ $imageAlt }}" 
             class="w-full h-full object-cover shadow-md">
    </div>
</div>

