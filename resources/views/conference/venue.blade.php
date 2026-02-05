@extends('layouts.app')

@section('title', 'Venue Information - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold text-gray-900 mb-4">Venue Information</h1>
      <h2 class="text-2xl font-bold text-primary mb-4">East Asia University of Technology</h2>
      <p class="text-lg text-gray-600 max-w-3xl mb-12">
        Phan Tay Nhac Street, Xuan Phuong Ward, Hanoi, Vietnam
      </p>
      <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-2 border-b-2 border-primary">Venue Photos</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-16">
        <div class="rounded-xl overflow-hidden shadow-lg border border-gray-200">
          <img src="{{ Storage::url('venue/1.jpg') }}" alt="Venue Photo 1" class="w-full h-full object-cover">
        </div>
        <div class="rounded-xl overflow-hidden shadow-lg border border-gray-200">
          <img src="{{ Storage::url('venue/2.jpg') }}" alt="Venue Photo 2" class="w-full h-full object-cover">
        </div>
        <div class="rounded-xl overflow-hidden shadow-lg border border-gray-200">
          <img src="{{ Storage::url('venue/3.jpg') }}" alt="Venue Photo 3" class="w-full h-full object-cover">
        </div>
      </div>
      <!-- Google Maps -->
      <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-2 border-b-2 border-primary">Location Map</h2>
      <div class="mb-16">
        <div class="rounded-xl overflow-hidden shadow-lg border border-gray-200">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3723.846341872477!2d105.74115357597!3d21.038833387431133!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3134548b3147edab%3A0x2f7e91d0ef7060ba!2zUGhhbiBUw6J5IE5o4bqhYywgUGjGsMahbmcgQ2FuaCwgTmFtIFThu6sgTGnDqm0sIEjDoCBO4buZaSwgVmlldG5hbQ!5e0!3m2!1sen!2s!4v1770019357544!5m2!1sen!2s"
            width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="w-full">
          </iframe>
        </div>
        <div class="mt-4 text-center">
          <a href="https://www.google.com/maps/place/Phan+T%C3%A2y+Nh%E1%BA%A1c,+Ph%C6%B0%C6%A1ng+Canh,+Nam+T%E1%BB%AB+Li%C3%AAm,+H%C3%A0+N%E1%BB%99i,+Vietnam/@21.0388334,105.7411536,17z/data=!3m1!4b1!4m6!3m5!1s0x3134548b3147edab:0x2f7e91d0ef7060ba!8m2!3d21.0388284!4d105.7437285!16s%2Fg%2F11msrj9d27?entry=ttu&g_ep=EgoyMDI2MDEyOC4wIKXMDSoASAFQAw%3D%3D"
            target="_blank" class="inline-flex items-center gap-2 text-primary hover:text-primary-dark font-medium">
            <span class="material-symbols-outlined">open_in_new</span>
            Open in Google Maps
          </a>
        </div>
      </div>

      <!-- Transportation Quick Links -->
      <div class="mb-16">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-2 border-b-2 border-primary">How to Get There</h2>
        <div class="grid gap-6 md:grid-cols-2">
          <a href="{{ route('travel.transportation') }}#taxi" class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10">
                <span class="material-symbols-outlined text-primary text-2xl">local_taxi</span>
              </div>
              <h3 class="text-lg font-bold text-gray-900">Taxi</h3>
            </div>
            <p class="text-gray-600 text-sm">
              Taxi service is available from Noi Bai International Airport (HAN) to the venue.
              Taxi fares are calculated according to the meter and should be around 300,000 to 350,000 VND.
            </p>
          </a>

          <a href="{{ route('travel.transportation') }}#private-car-service" class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10">
                <span class="material-symbols-outlined text-primary text-2xl">directions_car</span>
              </div>
              <h3 class="text-lg font-bold text-gray-900">Private Car Service</h3>
            </div>
            <p class="text-gray-600 text-sm">
              Hoa Binh Group provides private car service from Noi Bai International Airport to the hotel and vice versa.
              Professional drivers will meet you at the pick-up area and help with your luggage.
            </p>
          </a>
        </div>
      </div>

      <!-- Contact for Venue Questions -->
      <div class="bg-primary/5 rounded-xl p-8 border border-primary/20">
        <div class="text-center">
          <h2 class="text-2xl font-bold text-gray-900 mb-4">Need Help with Venue Information?</h2>
          <p class="text-gray-600 mb-6">
            If you have any questions about the venue or need assistance with directions,
            please don't hesitate to contact us.
          </p>
          <a href="{{ route('contact') }}"
            class="inline-flex items-center gap-2 rounded-lg bg-primary px-6 py-3 text-base font-bold text-white transition-colors hover:bg-primary-dark">
            <span class="material-symbols-outlined">mail</span>
            Contact Us
          </a>
        </div>
      </div>
    </div>
  </section>
@endsection
