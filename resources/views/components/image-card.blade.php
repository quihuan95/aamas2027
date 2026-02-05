@props([
    'image' => '',
    'imageAlt' => '',
    'title' => '',
    'content' => '',
])

<div class="bg-white shadow-md overflow-hidden">
    <!-- Image - Always on top -->
    <div class="w-full h-48 sm:h-56 md:h-64 overflow-hidden">
        <img src="{{ $image }}" alt="{{ $imageAlt }}" 
             class="w-full h-full object-cover">
    </div>
    
    <!-- Text Content - Always below image -->
    <div class="p-4">
        @if($title)
            <h3 class="text-xl font-bold text-gray-600 mb-3">{{ $title }}</h3>
        @endif
        <div class="text-base text-gray-600 leading-relaxed">
            {!! $content !!}
        </div>
    </div>
</div>

