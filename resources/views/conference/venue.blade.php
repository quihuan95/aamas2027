@extends('layouts.app')

@section('title', 'Venue Information - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold text-gray-900 mb-4">Venue Information</h1>
      <h2 class="text-2xl font-bold text-primary mb-4">East Asia University of Technology</h2>
      <p class="text-lg text-gray-600 max-w-3xl mb-12">
        Phan Tay Nhac Street, Xuan Phuong Ward, Hanoi, Vietnam
      </p>
      <!-- Google Maps -->
      <div class="mb-16">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-2 border-b-2 border-primary">Location Map</h2>
        <div class="rounded-xl overflow-hidden shadow-lg border border-gray-200">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.096466609234!2d105.78039731533223!3d21.02858979315348!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135ab4e6e8b5b3d%3A0x6b5c5b5c5b5c5b5c!2sPhan%20Tay%20Nhac%20Street%2C%20Xuan%20Phuong%20Ward%2C%20Hanoi%2C%20Vietnam!5e0!3m2!1sen!2sus!4v1234567890123!5m2!1sen!2sus"
            width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="w-full">
          </iframe>
        </div>
        <div class="mt-4 text-center">
          <a href="https://www.google.com/maps/search/?api=1&query=Phan+Tay+Nhac+Street,+Xuan+Phuong+Ward,+Hanoi,+Vietnam" target="_blank"
            class="inline-flex items-center gap-2 text-primary hover:text-primary-dark font-medium">
            <span class="material-symbols-outlined">open_in_new</span>
            Open in Google Maps
          </a>
        </div>
      </div>

      <!-- Transportation -->
      <div class="mb-16">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-2 border-b-2 border-primary">How to Get There</h2>
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10">
                <span class="material-symbols-outlined text-primary text-2xl">flight</span>
              </div>
              <h3 class="text-lg font-bold text-gray-900">By Air</h3>
            </div>
            <p class="text-gray-600 text-sm">
              Noi Bai International Airport (HAN) is approximately 30-45 minutes by car from the venue.
              Taxi and ride-sharing services are readily available.
            </p>
          </div>

          <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10">
                <span class="material-symbols-outlined text-primary text-2xl">directions_car</span>
              </div>
              <h3 class="text-lg font-bold text-gray-900">By Car</h3>
            </div>
            <p class="text-gray-600 text-sm">
              Parking facilities are available at the venue. The university is easily accessible
              via major roads in Hanoi.
            </p>
          </div>

          <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
            <div class="flex items-center gap-4 mb-4">
              <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10">
                <span class="material-symbols-outlined text-primary text-2xl">directions_bus</span>
              </div>
              <h3 class="text-lg font-bold text-gray-900">By Public Transport</h3>
            </div>
            <p class="text-gray-600 text-sm">
              Multiple bus routes serve the Xuan Phuong area. Check local transit apps for
              the most convenient route from your location.
            </p>
          </div>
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
