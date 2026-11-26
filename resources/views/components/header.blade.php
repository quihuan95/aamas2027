<header class="sticky top-0 z-50 w-full border-b border-[#e7ebf3] bg-white/95 backdrop-blur" x-data="{ mobileMenuOpen: false }">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex h-16 items-center justify-between">
      <!-- Logo -->
      <div class="flex items-center gap-2">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
          <img src="{{ asset('storage/logo/logo hội thảo ICDSAIA.png') }}" alt="ICDSAIA 2026 Logo" class="h-8 w-auto">
          <span class="text-xl font-bold tracking-tight text-gray-900">ICDSAIA 2026</span>
        </a>
      </div>
      <!-- Desktop Nav -->
      <nav class="hidden md:flex gap-4 items-center">
        <!-- About Dropdown -->
        <div class="relative group">
          <button class="text-sm font-medium text-gray-600 hover:text-primary flex items-center gap-1 {{ request()->routeIs('about.*') ? 'text-primary' : '' }}">
            About
            <span class="material-symbols-outlined text-sm">arrow_drop_down</span>
          </button>
          <div
            class="absolute left-0 mt-2 w-64 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 border border-gray-200">
            <div class="py-2">
              <a href="{{ route('about.conference') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">About Conference</a>
              <a href="{{ route('about.eaut') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">About EAUT</a>
              <a href="{{ route('about.salford') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">About University Of Salford</a>
              <a href="{{ route('about.acknowledgement') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Acknowledgement</a>
            </div>
          </div>
        </div>

        <!-- Conference Info Dropdown -->
        <div class="relative group">
          <button class="text-sm font-medium text-gray-600 hover:text-primary flex items-center gap-1 {{ request()->routeIs('conference.*') ? 'text-primary' : '' }}">
            Conference Info
            <span class="material-symbols-outlined text-sm">arrow_drop_down</span>
          </button>
          <div
            class="absolute left-0 mt-2 w-64 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 border border-gray-200">
            <div class="py-2">
              <a href="{{ route('conference.committee') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Committee</a>
              <a href="{{ route('conference.speaker') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Keynote Speaker</a>
              <a href="{{ route('conference.venue') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Venue Information</a>
              <a href="{{ route('conference.program') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Conference Program</a>
            </div>
          </div>
        </div>

        <!-- For Authors Dropdown -->
        <div class="relative group">
          <button class="text-sm font-medium text-gray-600 hover:text-primary flex items-center gap-1 {{ request()->routeIs('authors.*') ? 'text-primary' : '' }}">
            For Authors
            <span class="material-symbols-outlined text-sm">arrow_drop_down</span>
          </button>
          <div
            class="absolute left-0 mt-2 w-64 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 border border-gray-200">
            <div class="py-2">
              <a href="{{ route('authors.call-for-paper') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Call For Paper</a>
              <a href="{{ route('authors.important-dates') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Important Dates</a>
              <a href="{{ route('authors.paper-submission') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Paper Submission</a>
              <a href="{{ route('authors.guidelines') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Camera-Ready Submission Guidelines</a>
              <a href="{{ route('authors.presentation-guideline') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Presentation Guideline</a>
            </div>
          </div>
        </div>

        <!-- Registration Dropdown -->
        <div class="relative group">
          <button class="text-sm font-medium text-gray-600 hover:text-primary flex items-center gap-1 {{ request()->routeIs('registration.*') ? 'text-primary' : '' }}">
            Registration
            <span class="material-symbols-outlined text-sm">arrow_drop_down</span>
          </button>
          <div
            class="absolute left-0 mt-2 w-64 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 border border-gray-200">
            <div class="py-2">
              <a href="{{ route('registration.fees') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Registration Information</a>
              <a href="{{ route('registration.payment.create') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Register (Delegates)</a>
              <a href="{{ route('registration.payment.check') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Check Payment Status</a>
              <a href="{{ route('registration.payment.proof.find') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Upload Payment Proof</a>
            </div>
          </div>
        </div>

        <!-- Program Dropdown -->
        <div class="relative group">
          <button class="text-sm font-medium text-gray-600 hover:text-primary flex items-center gap-1 {{ request()->routeIs('program.*') ? 'text-primary' : '' }}">
            Program
            <span class="material-symbols-outlined text-sm">arrow_drop_down</span>
          </button>
          <div
            class="absolute left-0 mt-2 w-64 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 border border-gray-200">
            <div class="py-2">
              <a href="{{ route('program.schedule') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Overall Conference Schedule</a>
              <a href="{{ route('program.technical-session') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Technical Session
                Schedule</a>
            </div>
          </div>
        </div>

        <!-- Travel Info Dropdown -->
        <div class="relative group">
          <button class="text-sm font-medium text-gray-600 hover:text-primary flex items-center gap-1 {{ request()->routeIs('travel.*') ? 'text-primary' : '' }}">
            Travel Info
            <span class="material-symbols-outlined text-sm">arrow_drop_down</span>
          </button>
          <div
            class="absolute left-0 mt-2 w-64 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 border border-gray-200">
            <div class="py-2">
              <a href="{{ route('travel.about-hanoi') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">About Hanoi</a>
              <a href="{{ route('travel.visa') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Vietnam Visa</a>
              <a href="{{ route('travel.transportation') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Transportation</a>
              <a href="{{ route('travel.accommodation') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Accommodation</a>
            </div>
          </div>
        </div>

        <!-- Gallery Dropdown -->
        <div class="relative group">
          <button class="text-sm font-medium text-gray-600 hover:text-primary flex items-center gap-1 {{ request()->routeIs('gallery.*') ? 'text-primary' : '' }}">
            Gallery
            <span class="material-symbols-outlined text-sm">arrow_drop_down</span>
          </button>
          <div
            class="absolute left-0 mt-2 w-64 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 border border-gray-200">
            <div class="py-2">
              <a href="{{ route('gallery.photos') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Photo Gallery</a>
              <a href="{{ route('gallery.videos') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Video Gallery</a>
              <a href="{{ route('gallery.download') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary">Download</a>
            </div>
          </div>
        </div>

        {{-- <a class="text-sm font-medium text-gray-600 hover:text-primary {{ request()->routeIs('news') ? 'text-primary' : '' }}" href="{{ route('news') }}">News</a> --}}
        <a class="text-sm font-medium text-gray-600 hover:text-primary {{ request()->routeIs('contact') ? 'text-primary' : '' }}" href="{{ route('contact') }}">Contact</a>

        <a class="inline-flex items-center justify-center rounded-lg bg-primary px-5 py-2 text-sm font-bold text-white transition-colors hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2"
          href="https://cmt3.research.microsoft.com/User/Login?ReturnUrl=%2FICDSAIA2026%2FSubmission%2FIndex" target="_blank">
          Submit Paper
        </a>
      </nav>
      <!-- Mobile Menu Button -->
      <div class="flex md:hidden">
        <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-600" type="button">
          <span class="material-symbols-outlined" x-show="!mobileMenuOpen">menu</span>
          <span class="material-symbols-outlined" x-show="mobileMenuOpen">close</span>
        </button>
      </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform -translate-y-2"
      x-transition:enter-end="opacity-100 transform translate-y-0" x-transition:leave="transition ease-in duration-150"
      x-transition:leave-start="opacity-100 transform translate-y-0" x-transition:leave-end="opacity-0 transform -translate-y-2"
      class="md:hidden border-t border-gray-200 mt-4 pt-4 pb-4">
      <nav class="flex flex-col gap-4">
        <a href="{{ route('home') }}" class="text-sm font-medium text-gray-600 hover:text-primary {{ request()->routeIs('home') ? 'text-primary' : '' }}">Home</a>
        <a href="{{ route('about.conference') }}" class="text-sm font-medium text-gray-600 hover:text-primary">About</a>
        <a href="{{ route('conference.committee') }}" class="text-sm font-medium text-gray-600 hover:text-primary">Conference Info</a>
        <a href="{{ route('conference.program') }}" class="pl-4 text-sm font-medium text-gray-600 hover:text-primary">Conference Program</a>
        <a href="{{ route('authors.call-for-paper') }}" class="text-sm font-medium text-gray-600 hover:text-primary">For Authors</a>
        <a href="{{ route('authors.presentation-guideline') }}" class="pl-4 text-sm font-medium text-gray-600 hover:text-primary">Presentation Guideline</a>
        <a href="{{ route('registration.fees') }}" class="text-sm font-medium text-gray-600 hover:text-primary">Registration</a>
        <a href="{{ route('program.schedule') }}" class="text-sm font-medium text-gray-600 hover:text-primary">Overall Conference Schedule</a>
        <a href="{{ route('program.technical-session') }}" class="text-sm font-medium text-gray-600 hover:text-primary">Technical Session Schedule</a>
        <a href="{{ route('travel.about-hanoi') }}" class="text-sm font-medium text-gray-600 hover:text-primary">About Hanoi</a>
        <a href="{{ route('travel.visa') }}" class="text-sm font-medium text-gray-600 hover:text-primary">Travel Info</a>
        <a href="{{ route('gallery.photos') }}" class="text-sm font-medium text-gray-600 hover:text-primary">Gallery</a>
        <a href="{{ route('news') }}" class="text-sm font-medium text-gray-600 hover:text-primary">News</a>
        <a href="{{ route('contact') }}" class="text-sm font-medium text-gray-600 hover:text-primary">Contact</a>
        <a href="https://cmt3.research.microsoft.com/User/Login?ReturnUrl=%2FICDSAIA2026%2FSubmission%2FIndex" target="_blank" class="text-sm font-medium text-gray-600 hover:text-primary">Submit Paper</a>
      </nav>
    </div>
  </div>
</header>
