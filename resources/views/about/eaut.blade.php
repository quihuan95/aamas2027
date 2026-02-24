@extends('layouts.app')

@section('title', 'About EAUT - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold text-gray-900 mb-8">About EAUT</h1>
      <div class="prose prose-lg max-w-none text-justify">
        <p class="text-lg text-gray-600 leading-relaxed mb-6">
          East Asia University of Technology (EAUT) has demonstrated strong and growing capacity in organizing high-level international academic conferences, particularly in the
          fields of Artificial Intelligence, computer networks, and advanced computing. The University has successfully hosted and co-organized major international events such as the
          International Conference on Principles of Knowledge Representation and Reasoning (KR 2024), and is currently preparing for ICISN 2026 (International Conference on
          Information Science and Networks). Building on this solid foundation, EAUT is also in the process of hosting AAMAS 2027, one of the world’s leading conferences in
          multi-agent systems. These milestones reflect not only EAUT’s organizational professionalism and strong international networks, but also its research capacity and
          commitment to advancing applied research and innovation in Vietnam.
        </p>
        <p class="text-lg text-gray-600 leading-relaxed">
          We warmly welcome researchers, scholars, and practitioners from around the world to join us in Hanoi for ICDSAIA 2026, an excellent opportunity to exchange ideas, present
          cutting-edge research, and experience one of Southeast Asia’s most dynamic academic and cultural destinations.
        </p>

        <h2 class="text-2xl font-bold text-gray-900 mb-4 mt-8">EAUT Photo Gallery</h2>
        <div class="fixed top-0 left-0 w-full h-full bg-black/50 z-50 hidden" id="photo-gallery" onclick="togglePhotoGallery()">
          <div class="w-full h-full flex items-center justify-center">
            <div class="w-full h-full flex items-center justify-center">
              <img id="photo-gallery-image" src="" alt="EAUT's Library Photo" class="w-[80vw] h-auto max-h-[80vh] object-contain">
              <button class="absolute top-4 right-4 text-white text-2xl cursor-pointer">
                <span class="material-symbols-outlined">close</span>
              </button>
            </div>
          </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-16">
          @php
            $images = [
              '1.jpg',
              '2.jpg',
              '3.jpg',
              '4.jpg',
              '5.jpg',
              '6.jpg',
              '7.jpg',
              '8.jpg',
              '9.jpg',
              '10.jpg',
              '11.jpg',
              '12.jpg',
              '13.jpg',
              '14.jpg',
              '15.jpg',
              '16.jpg',
              '17.jpg',
              '18.jpg',
              '19.jpg',
              '20.jpg',
              '21.jpg',
            ];
          @endphp
          @foreach ($images as $image)
            <div class="rounded-xl overflow-hidden shadow-lg border border-gray-200 cursor-pointer" onclick="togglePhotoGallery('{{ Storage::url('about_eaut/' . $image) }}')">
              <img src="{{ Storage::url('about_eaut/' . $image) }}" alt="EAUT's Library Photo" class="w-full h-full object-cover">
            </div>
          @endforeach
      </div>
    </div>
  </section>
  <script>
    function togglePhotoGallery(image) {
      document.getElementById('photo-gallery').classList.toggle('hidden');
      document.getElementById('photo-gallery-image').src = image;
    }
  </script>
@endsection
