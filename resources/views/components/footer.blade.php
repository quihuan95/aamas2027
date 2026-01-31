<footer class="bg-white border-t border-gray-200 pt-16 pb-8">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-4">
            <!-- Brand & Summary -->
            <div class="space-y-4">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('storage/logo/logo hội thảo ICDSAIA.png') }}" alt="ICDSAIA 2026 Logo" class="h-6 w-auto">
                    <span class="text-lg font-bold text-gray-900">ICDSAIA 2026</span>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Welcome to the 2nd International Conference on Data Science, AI and Applications. 
                    We are excited to welcome you where experts, researchers, and innovators from around 
                    the world will gather to explore the latest advancements in Data Science, Artificial Intelligence, 
                    and their real-world applications.
                </p>
            </div>
            
            <!-- Conference Links -->
            <div>
                <h3 class="mb-4 text-sm font-bold uppercase tracking-wider text-gray-900">Conference</h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li><a href="{{ route('authors.call-for-paper') }}" class="hover:text-primary transition-colors">Call for Papers</a></li>
                    <li><a href="{{ route('conference.committee') }}" class="hover:text-primary transition-colors">Committees</a></li>
                    <li><a href="{{ route('conference.speaker') }}" class="hover:text-primary transition-colors">Keynote Speakers</a></li>
                    <li><a href="{{ route('program.schedule') }}" class="hover:text-primary transition-colors">Program Schedule</a></li>
                </ul>
            </div>
            
            <!-- Information Links -->
            <div>
                <h3 class="mb-4 text-sm font-bold uppercase tracking-wider text-gray-900">Information</h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li><a href="{{ route('authors.call-for-paper') }}" class="hover:text-primary transition-colors">Registration</a></li>
                    <li><a href="{{ route('travel.visa') }}" class="hover:text-primary transition-colors">Venue &amp; Travel</a></li>
                    <li><a href="{{ route('gallery.photos') }}" class="hover:text-primary transition-colors">Gallery</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-primary transition-colors">Contact Us</a></li>
                </ul>
            </div>
            
            <!-- Contact Information -->
            <div>
                <h3 class="mb-4 text-sm font-bold uppercase tracking-wider text-gray-900">Contact</h3>
                <ul class="space-y-3 text-sm text-gray-600">
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-base mt-0.5">phone</span>
                        <span>+84 (0)988 068 075</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-base mt-0.5">mail</span>
                        <a href="mailto:p.nckh@eaut.edu.vn" class="hover:text-primary transition-colors">p.nckh@eaut.edu.vn</a>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-base mt-0.5">location_on</span>
                        <span>Phan Tay Nhac Street, Xuan Phuong Ward, Hanoi, Vietnam</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="mt-16 border-t border-gray-200 pt-8 text-center text-sm text-gray-500">
            <p>© 2026 ICDSAIA. All rights reserved.</p>
        </div>
    </div>
</footer>
