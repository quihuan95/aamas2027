@extends('layouts.app')

@section('title', 'Contact - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold text-gray-900 mb-8">Contact Us</h1>
      <div class="bg-background-off rounded-xl p-8">
        <div class="space-y-6">
          <div class="flex items-start gap-4">
            <span class="material-symbols-outlined text-primary text-2xl">phone</span>
            <div>
              <h3 class="text-lg font-bold text-gray-900 mb-2">Phone</h3>
              <p class="text-gray-600">+84 (0)988 068 075</p>
            </div>
          </div>
          <div class="flex items-start gap-4">
            <span class="material-symbols-outlined text-primary text-2xl">mail</span>
            <div>
              <h3 class="text-lg font-bold text-gray-900 mb-2">Email</h3>
              <p class="text-gray-600">p.nckh@eaut.edu.vn</p>
            </div>
          </div>
          <div class="flex items-start gap-4">
            <span class="material-symbols-outlined text-primary text-2xl">location_on</span>
            <div>
              <h3 class="text-lg font-bold text-gray-900 mb-2">Location</h3>
              <p class="text-gray-600">Phan Tay Nhac Street, Xuan Phuong Ward, Hanoi, Vietnam</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Google Maps -->
      <div class="mb-16">
        <div class="rounded-xl overflow-hidden shadow-lg border border-gray-200">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3723.846341872477!2d105.74115357597!3d21.038833387431133!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3134548b3147edab%3A0x2f7e91d0ef7060ba!2zUGhhbiBUw6J5IE5o4bqhYywgUGjGsMahbmcgQ2FuaCwgTmFtIFThu6sgTGnDqm0sIEjDoCBO4buZaSwgVmlldG5hbQ!5e0!3m2!1sen!2s!4v1770019357544!5m2!1sen!2s"
            width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="w-full">
          </iframe>
        </div>
        <div class="mt-4 text-center">
          <a href="https://www.google.com/maps/place/Phan+T%C3%A2y+Nh%E1%BA%A1c,+Ph%C6%B0%C6%A1ng+Canh,+Nam+T%E1%BB%AB+Li%C3%AAm,+H%C3%A0+N%E1%BB%99i,+Vietnam/@21.0388334,105.7411536,17z/data=!3m1!4b1!4m6!3m5!1s0x3134548b3147edab:0x2f7e91d0ef7060ba!8m2!3d21.0388284!4d105.7437285!16s%2Fg%2F11msrj9d27?entry=ttu&g_ep=EgoyMDI2MDEyOC4wIKXMDSoASAFQAw%3D%3D" target="_blank"
            class="inline-flex items-center gap-2 text-primary hover:text-primary-dark font-medium">
            <span class="material-symbols-outlined">open_in_new</span>
            Open in Google Maps
          </a>
        </div>
      </div>
    </div>
  </section>
@endsection
