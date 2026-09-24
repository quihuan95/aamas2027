@props([
    'image' => '',
    'imageAlt' => '',
    'name' => '',
    'affiliation' => '',
    'topic' => '',
    'biography' => '',
    'googleScholar' => '',
    'abstract' => '',
])

<div class="group flex flex-col p-4 items-center speaker">
  <div class="flex flex-col items-center">
    <div class="mb-6 h-40 w-40 overflow-hidden rounded-full border-4 border-gray-200 shadow-lg">
      <div class="h-full w-full bg-cover bg-center" data-alt="{{ $imageAlt }}" style="background-image: url('{{ asset('storage/keynote/' . $image) }}');">
      </div>
    </div>
    <h3 class="text-xl font-bold text-gray-900">{{ $name }}</h3>
    <p class="text-sm font-medium text-primary">{{ $affiliation }}</p>
    @if ($topic)
      <p class="mt-2 text-center text-sm text-gray-600">"{{ $topic }}"</p>
    @endif
    <p class="mt-2 text-center text-sm translate-x-2 text-primary biography-link hover:text-primary-dark cursor-pointer">
      Biography <x-site-icon name="chevron-down" class="w-4 h-4 inline-block icon-down" />
    </p>
  </div>
  <div class="bio-container text-justify mt-4 hidden">
    @if ($biography)
      <p class="text-sm text-gray-600">{{ $biography }}</p>
    @endif
    @if ($googleScholar)
      <p class="text-sm text-gray-600 text-left mt-4 flex items-center gap-2">
        <x-site-icon name="academic-cap" class="w-5 h-5 text-primary" />
        <span>Google Scholar:</span>
        <a class="text-primary hover:text-primary-dark underline flex items-center gap-1" href="{{ $googleScholar }}" target="_blank">
          <span>View Profile</span>
          <x-site-icon name="arrow-right" class="w-4 h-4" />
        </a>
      </p>
    @endif
  </div>
  @if ($abstract)
    <p class="mt-4 text-center text-sm translate-x-2 text-primary abstract-link hover:text-primary-dark cursor-pointer">
      Abstract <x-site-icon name="chevron-down" class="w-4 h-4 inline-block icon-down" />
    </p>
  @endif
  @if ($abstract)
    <div class="abstract-container text-justify hidden">
      <p class="text-sm text-gray-600 text-left mt-4">{{ $abstract }}</p>
    </div>
  @endif
</div>
