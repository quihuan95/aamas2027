<section class="bg-primary py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="mb-4 text-3xl font-bold text-white sm:text-4xl">Important Information</h2>
            <p class="text-lg text-white/90 max-w-2xl mx-auto">
                Quick access to essential conference information and resources.
            </p>
        </div>
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4 max-w-6xl mx-auto">
            <!-- Important Dates -->
            <a href="{{ route('authors.important-dates') }}" 
               class="group bg-white/10 backdrop-blur rounded-xl p-6 hover:bg-white/20 transition-all border border-white/20 hover:border-white/40">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-white/20 group-hover:bg-white transition-colors">
                        <span class="material-symbols-outlined text-white text-2xl">event</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-white group-hover:text-white transition-colors">Important Dates</h3>
                        <p class="text-sm text-white/80">Deadlines & milestones</p>
                    </div>
                </div>
            </a>
            
            <!-- Call for Papers -->
            <a href="{{ route('authors.call-for-paper') }}" 
               class="group bg-white/10 backdrop-blur rounded-xl p-6 hover:bg-white/20 transition-all border border-white/20 hover:border-white/40">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-white/20 group-hover:bg-white transition-colors">
                        <span class="material-symbols-outlined text-white text-2xl">description</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-white group-hover:text-white transition-colors">Call for Papers</h3>
                        <p class="text-sm text-white/80">Submission guidelines</p>
                    </div>
                </div>
            </a>
            
            <!-- Venue -->
            <a href="{{ route('conference.venue') }}" 
               class="group bg-white/10 backdrop-blur rounded-xl p-6 hover:bg-white/20 transition-all border border-white/20 hover:border-white/40">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-white/20 group-hover:bg-white transition-colors">
                        <span class="material-symbols-outlined text-white text-2xl">location_on</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-white group-hover:text-white transition-colors">Venue</h3>
                        <p class="text-sm text-white/80">Conference location</p>
                    </div>
                </div>
            </a>
            
            <!-- Accommodation -->
            <a href="{{ route('travel.accommodation') }}" 
               class="group bg-white/10 backdrop-blur rounded-xl p-6 hover:bg-white/20 transition-all border border-white/20 hover:border-white/40">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-white/20 group-hover:bg-white transition-colors">
                        <span class="material-symbols-outlined text-white text-2xl">mail</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-white group-hover:text-white transition-colors">Accommodation</h3>
                        <p class="text-sm text-white/80">Hotel booking details</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>
