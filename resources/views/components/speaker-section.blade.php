@props([
    'title' => 'Keynote Speakers',
    'speakers' => [],
])

@push('styles')
  <style>
    .speaker:hover {
      border-radius: 20px;
      box-shadow: 0 0 10px 0 rgba(0, 0, 0, 0.1);
      background-color: #f0f0f0;
      transition: all 0.4s ease-in-out;
    }

    .speaker {
      transition: all 0.4s ease-in-out;
    }

    .speaker.active {
      border-radius: 20px;
      box-shadow: 0 0 10px 0 rgba(0, 0, 0, 0.1);
      background-color: #f0f0f0;
    }

    .icon-down {
      display: inline-block;
      transition: transform 0.2s ease-in-out;
    }

    .biography-link.active .icon-down,
    .abstract-link.active .icon-down {
      transform: rotateX(180deg);
    }

  </style>
@endpush

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const SCROLL_OFFSET = 430;
      const SCROLL_DELAY = 100;

      const hideAllBios = (except) => {
        document.querySelectorAll('.bio-container')
          .forEach(container => {
            if (container !== except) container.classList.add('hidden');
          });
      };

      const hideAllAbstracts = (except) => {
        document.querySelectorAll('.abstract-container')
          .forEach(container => {
            if (container !== except) container.classList.add('hidden');
          });
      };

      const removeAllActive = (except) => {
        document.querySelectorAll('.speaker, .biography-link, .abstract-link')
          .forEach(speaker => {
            if (speaker !== except) speaker.classList.remove('active');
          });
      };

      const scrollToAbstract = (element) => {
        setTimeout(() => {
          const top = element.getBoundingClientRect().top + window.pageYOffset - SCROLL_OFFSET;
          window.scrollTo({
            top,
            behavior: 'smooth'
          });
        }, SCROLL_DELAY);
      };

      const scrollToBio = (element) => {
        setTimeout(() => {
          const top = element.getBoundingClientRect().top + window.pageYOffset - SCROLL_OFFSET;
          window.scrollTo({
            top,
            behavior: 'smooth'
          });
        }, SCROLL_DELAY);
      };

      document.querySelectorAll('.biography-link').forEach(link => {
        link.addEventListener('click', (e) => {
          e.preventDefault();
          const speaker = link.closest('.speaker');
          const bio = speaker.querySelector('.bio-container');
          const wasHidden = bio.classList.contains('hidden');

          // Remove active from all other speakers
          removeAllActive(speaker);

          // Hide all other bios
          hideAllBios(bio);

          // Toggle bio visibility
          bio.classList.toggle('hidden');

          // Toggle active class based on bio visibility
          if (wasHidden) {
            link.classList.add('active');
            scrollToBio(bio);
          } else {
            link.classList.remove('active');
          }
        });
      });

      document.querySelectorAll('.abstract-link').forEach(link => {
        link.addEventListener('click', (e) => {
          e.preventDefault();
          const speaker = link.closest('.speaker');
          const abstract = speaker.querySelector('.abstract-container');
          const wasHidden = abstract.classList.contains('hidden');

          // Remove active from all other speakers
          removeAllActive(speaker);

          // Hide all other abstracts
          hideAllAbstracts(abstract);

          // Toggle abstract visibility
          abstract.classList.toggle('hidden');

          // Toggle active class based on abstract visibility
          if (wasHidden) {
            link.classList.add('active');
            scrollToAbstract(abstract);
          } else {
            link.classList.remove('active');
          }
        });
      });
    });
  </script>
@endpush

<section class="bg-white py-12" id="speakers">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="mb-12 flex flex-col items-center text-center">
      <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">{{ $title }}</h2>
      <div class="mt-4 h-1 w-20 rounded bg-primary"></div>
    </div>
    <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-3 speakers">
      @foreach ($speakers as $speaker)
        <x-speaker-card :image="$speaker['image']" :image-alt="$speaker['imageAlt'] ?? $speaker['name']" :name="$speaker['name']" :affiliation="$speaker['affiliation']" :topic="$speaker['topic'] ?? ''" :biography="$speaker['biography'] ?? ''" :google-scholar="$speaker['googleScholar'] ?? ''" :abstract="$speaker['abstract'] ?? ''" />
      @endforeach
    </div>
  </div>
</section>
