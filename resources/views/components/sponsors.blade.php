@php
    use Illuminate\Support\Facades\Storage;
@endphp

<section class="bg-gray-50 py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-2xl font-bold text-gray-900">Organized by</h2>
            <div class="mt-2 h-0.5 w-12 bg-primary mx-auto"></div>
        </div>
        <div
            class="flex flex-wrap justify-center items-center gap-12 opacity-70 transition-all duration-500">
            <!-- Organized by logos -->
            <div class="flex items-center justify-center">
                <img src="{{ Storage::url('logo/organized_1.png') }}" alt="Organized by 1" class="h-20 w-auto object-contain">
            </div>
            <div class="flex items-center justify-center">
                <img src="{{ Storage::url('logo/organized_2.png') }}" alt="Organized by 2" class="h-24 w-auto object-contain">
            </div>
            <div class="flex items-center justify-center">
                <img src="{{ Storage::url('logo/organized_3.png') }}" alt="Organized by 3" class="h-18 w-auto object-contain">
            </div>
        </div>
        <div class="text-center mt-20 mb-10">
            <h2 class="text-2xl font-bold text-gray-900">Publication</h2>
            <div class="mt-2 h-0.5 w-12 bg-primary mx-auto"></div>
        </div>
        <div
            class="flex flex-wrap justify-center items-center gap-12 transition-all duration-500">
            <!-- Organized Publication logos -->
            <div class="flex items-center justify-center">
                <img src="{{ Storage::url('publication/Springer.png') }}" alt="Organized Publication 1" class="h-15 w-auto object-contain">
            </div>
            <div class="flex items-center justify-center">
                <img src="{{ Storage::url('publication/SNCS.png') }}" alt="Organized Publication 1" class="h-28 w-auto object-contain">
            </div>
            <div class="flex items-center justify-center">
                <img src="{{ Storage::url('publication/Artificial Intelligence and Applications Journal.png') }}" alt="Organized Publication 2" class="h-28 w-auto object-contain">
            </div>
            <div class="flex items-center justify-center">
                <img src="{{ Storage::url('publication/Bonview Publishing.png') }}" alt="Organized Publication 3" class="h-28 w-auto object-contain">
            </div>
        </div>
    </div>
</section>


