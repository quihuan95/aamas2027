@extends('layouts.app')

@section('title', 'Keynote Speaker - ICDSAIA 2026')

<style>
  .speaker:hover {
    border-radius: 20px;
    box-shadow: 0 0 10px 0 rgba(0, 0, 0, 0.1);
    background-color: #f0f0f0;
    transition: all 0.4s ease-in-out;
    /* grid-column: 1 / -1; */
  }

  .speaker {
    transition: all 0.4s ease-in-out;
  }

  .speaker.active {
    border-radius: 20px;
    box-shadow: 0 0 10px 0 rgba(0, 0, 0, 0.1);
    background-color: #f0f0f0;
    /* grid-column: 1 / -1; */
  }

  .icon-down {
    display: inline-block;
    transition: transform 0.2s ease-in-out;
  }

  .speaker.active .icon-down {
    transform: rotateX(180deg);
  }
</style>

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

    const removeAllActive = (except) => {
      document.querySelectorAll('.speaker')
        .forEach(speaker => {
          if (speaker !== except) speaker.classList.remove('active');
        });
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
          speaker.classList.add('active');
          scrollToBio(bio);
        } else {
          speaker.classList.remove('active');
        }
      });
    });
  });
</script>

@section('content')
  <section class="bg-white py-20" id="speakers">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="mb-12 flex flex-col items-center text-center">
        <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Keynote
          Speakers</h2>
        <div class="mt-4 h-1 w-20 rounded bg-primary"></div>
      </div>
      <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-3 speakers">
        <!-- Speaker 1 -->
        <div class="group flex flex-col p-4 items-center speaker">
          <div class="flex flex-col items-center">
            <div class="mb-6 h-40 w-40 overflow-hidden rounded-full border-4 border-gray-200 shadow-lg">
              <div class="h-full w-full bg-cover bg-center" data-alt="Professional headshot of a woman in business attire"
                style="background-image: url('https://isi.irins.org/profile_images/60473.jpg');">
              </div>
            </div>
            <h3 class="text-xl font-bold text-gray-900">Dr. Umapada Pal</h3>
            <p class="text-sm font-medium text-primary">Stanford University</p>
            <p class="mt-2 text-center text-sm text-gray-600">"The Future of Generative
              AI in Healthcare"</p>
            <p class="mt-2 text-center text-sm text-primary biography-link hover:text-primary-dark cursor-pointer">Biography <x-icon name="chevron-down" class="w-4 h-4 inline-block icon-down" /></p>
          </div>
          <div class="bio-container text-justify mt-4 hidden">
            <p class="text-sm text-gray-600">Umapada Pal received his PhD from Indian Statistical Institute in 1997 and he did his Post Doctoral research at INRIA, France. From
              January 1997, he is a faculty member of Computer Vision and Pattern Recognition Unit of the Indian Statistical Institute, Kolkata. He was the former Head and at present
              he is a Professor of Computer Vision and Pattern Recognition Unit. He is also an Adjunct Professor of University of Technology Sydney, Australia. His fields of research
              interest are towards different pattern recognition and computer vision problems like Digital document analysis, Camera/video text processing, Biometrics, Image
              retrieval, Keyword spotting, Video analysis, Medical image analysis, Pose estimation, Image/video generation etc. He has published more than 520 research papers in
              various international journals, conference proceedings and edited volumes. He is a Fellow of International Association for Pattern Recognition (IAPR), Fellow of the
              Asia-Pacific Artificial Intelligence Association (AAIA), Fellow of the Indian National Academy of Engineering (INAE), fellow of the West Bengal Academy of Science and
              Technology etc. He is among the top two percent scientists in the world as listed by the Stanford University in 2020, 2021 as well as in the current year 2022.</p>
              <p class="text-sm text-gray-600 text-left mt-4 flex items-center gap-2">
                <x-icon name="academic-cap" class="w-5 h-5 text-primary" />
                <span>Google Scholar:</span>
                <a class="text-primary hover:text-primary-dark underline flex items-center gap-1" href="https://scholar.google.com/citations?user=2_z_CogAAAAJ&hl=en" target="_blank">
                  <span>View Profile</span>
                  <x-icon name="arrow-right" class="w-4 h-4" />
                </a>
              </p>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
