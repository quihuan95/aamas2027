@extends('layouts.app')

@section('title', 'Call For Paper - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold text-gray-900 mb-8">Call For Paper</h1>

      <x-call-for-paper-introduction />

      {{-- @php
      $honoraryChairs = [['name' => 'Dinh Van Thanh', 'country' => 'Vietnam'], ['name' => 'Annalu Waller', 'country' =>
      'UK']];

      $generalChairs = [
      ['name' => 'Mo Saraee', 'country' => 'UK'],
      ['name' => 'Dinh Van Thanh', 'country' => 'Vietnam'],
      ['name' => 'Umapada Pal', 'country' => 'India'],
      ['name' => 'Michael Blumenstein', 'country' => 'Australia'],
      ['name' => 'Rajesh Palit', 'country' => 'Bangladesh'],
      ];

      $programChairs = [
      ['name' => 'Shivakumara Palaiahnakote', 'country' => 'UK'],
      ['name' => 'Nguyen Nam Hoang', 'country' => 'Vietnam'],
      ['name' => 'Angelo Cangelosi', 'country' => 'UK'],
      ['name' => 'Pradeep K. Atrey', 'country' => 'USA'],
      ];

      $workshopChairs = [
      ['name' => 'Azadeh Mohammadi', 'country' => 'UK'],
      ['name' => 'Taha Mansouri', 'country' => 'UK'],
      ['name' => 'Tong Lu', 'country' => 'China'],
      ['name' => 'Mohammad Rashedur Rahman', 'country' => 'Bangladesh'],
      ['name' => 'Le Trung Thuc', 'country' => 'Vietnam'],
      ['name' => 'Le Duc Huy', 'country' => 'Vietnam'],
      ];

      $awardChairs = [
      ['name' => 'Haomin Yu', 'country' => 'UK'],
      ['name' => 'Georgios A. Dafoulas', 'country' => 'UK'],
      ['name' => 'Behrouz Shahgholi', 'country' => 'Iran'],
      ['name' => 'Kaushik Deb', 'country' => 'Bangladesh'],
      ];

      $financeChairs = [
      ['name' => 'Nguyen Thi Thanh Huyen', 'country' => 'Vietnam'],
      ['name' => 'Maybin Muyeba', 'country' => 'UK'],
      ['name' => 'Nathan Topping', 'country' => 'UK'],
      ];

      $publicationChairs = [
      ['name' => 'Nguyen Thi Thanh Nhan', 'country' => 'Vietnam'],
      ['name' => 'Muhammad Hammad Saleem', 'country' => 'UK'],
      ['name' => 'Wataru Oyama', 'country' => 'Japan'],
      ];

      $publicityChairs = [
      ['name' => 'Pham Ngoc Tuyen', 'country' => 'Vietnam'],
      ['name' => 'Henry Senior', 'country' => 'UK'],
      ['name' => 'Shijian', 'country' => 'Singapore'],
      ['name' => 'Saqib Hakak', 'country' => 'Canada'],
      ['name' => 'Rowani Odum', 'country' => 'Bahrain'],
      ];

      $organizingChairs = [
      ['name' => 'Thai The Hung', 'country' => 'Vietnam'],
      ['name' => 'Nguyen Vinh An', 'country' => 'Vietnam'],
      ['name' => 'Nguyen Thu Ha', 'country' => 'Vietnam'],
      ['name' => 'Phan Thi Yen', 'country' => 'Vietnam'],
      ['name' => 'Tran Thi Thu Trang', 'country' => 'Vietnam'],
      ['name' => 'Kaveh Kiani', 'country' => 'UK'],
      ];
      @endphp

      <x-chairs-section title="Honorary Chairs" :members="$honoraryChairs" />
      <x-chairs-section title="General Chairs" :members="$generalChairs" />
      <x-chairs-section title="Program Chairs" :members="$programChairs" />
      <x-chairs-section title="Workshop Chairs" :members="$workshopChairs" />
      <x-chairs-section title="Award Chairs" :members="$awardChairs" />
      <x-chairs-section title="Finance Chairs" :members="$financeChairs" />
      <x-chairs-section title="Publication Chairs" :members="$publicationChairs" />
      <x-chairs-section title="Publicity Chairs" :members="$publicityChairs" />
      <x-chairs-section title="Organizing Chairs" :members="$organizingChairs" /> --}}

      <div x-data="{ imagePreviewOpen: false }" x-cloak>
        <h3 class="text-2xl font-bold text-primary mb-4 mt-8">The main Topics of Interest but not Limited to the Following
        </h3>
        <div class="relative flex flex-col lg:flex-row gap-4">
          <ul class="list-disc list-inside space-y-2 pl-4 text-gray-600 leading-relaxed lg:w-[calc(50%-0.5rem)]">
            <li>Data Science and Big Data Analytics</li>
            <li>Computer Vision and Image Processing</li>
            <li>Pattern Recognition and Pattern Analysis</li>
            <li>Natural Language Processing (NLP)</li>
            <li>Machine Learning and Deep Learning</li>
            <li>Graph and Geometric Deep learning (e.g., GNNs)</li>
            <li>Knowledge Representation and Reasoning</li>
            <li>AI in Robotics and Autonomous Systems</li>
            <li>AI in Cybersecurity</li>
            <li>AI in Healthcare and Life Sciences</li>
            <li>AI in Education and Personalized Learning</li>
            <li>AI in Industry 4.0 and Smart Manufacturing</li>
            <li>Ethics, Fairness, Transparency, and Governance in AI</li>
            <li>AI and IoT for Smart Agriculture and AI for Smart City</li>
            <li>AI in Telecommunications Networks</li>
            <li>AI for Accessibility and Assistive Technologies</li>
            <li>Emerging and Innovative Applications of AI and Data Science</li>
          </ul>
          <div
            class="lg:absolute lg:left-[calc(50%+0.5rem)] lg:top-0 lg:right-0 lg:bottom-0 lg:w-[calc(50%-0.5rem)] cursor-pointer overflow-hidden"
            @click="imagePreviewOpen = true">
            <img src="{{ Storage::url('images/CALL FOR PAPERS_ICDSAIA 2026_page-0001.jpg') }}" alt="Topics of Interest"
              class="h-full w-auto object-contain">
          </div>
        </div>

        {{-- Preview overlay --}}
        <div x-show="imagePreviewOpen" x-transition:enter="transition ease-out duration-200"
          x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
          x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
          x-transition:leave-end="opacity-0"
          class="fixed inset-0 z-[100] flex items-center justify-center bg-black/80 p-4"
          @click.self="imagePreviewOpen = false" @keydown.escape.window="imagePreviewOpen = false" style="display: none;">
          <button type="button" aria-label="Close preview"
            class="absolute top-4 right-4 rounded-full bg-white/10 p-2 text-white hover:bg-white/20 transition-colors z-10"
            @click="imagePreviewOpen = false">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
          <img src="{{ asset('storage/images/CALL FOR PAPERS_ICDSAIA 2026_page-0001.jpg') }}"
            alt="Topics of Interest — full size"
            class="max-h-full max-w-full w-auto h-auto object-contain rounded shadow-2xl" @click.stop>
        </div>
      </div>

      <h3 class="text-2xl font-bold text-primary mb-4 mt-8">Important Dates (GMT+7)</h3>
      <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-gray-600">
          <thead class="bg-primary/5">
            <tr>
              <th scope="col" class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Event</th>
              <th scope="col" class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Date</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white">
            <tr>
              <td class="px-4 py-3 font-medium text-gray-900">Submission Deadline</td>
              <td class="px-4 py-3">30 July 2026</td>
            </tr>
            <tr>
              <td class="px-4 py-3 font-medium text-gray-900">Notification of Acceptance</td>
              <td class="px-4 py-3">24 September 2026</td>
            </tr>
            <tr>
              <td class="px-4 py-3 font-medium text-gray-900">Camera-Ready Submission</td>
              <td class="px-4 py-3">05 October 2026</td>
            </tr>
            <tr>
              <td class="px-4 py-3 font-medium text-gray-900">Conference Date & Place</td>
              <td class="px-4 py-3">9-10 December, Hanoi, Vietnam</td>
            </tr>
          </tbody>
        </table>
      </div>

      <h3 class="text-2xl font-bold text-primary mb-4 mt-8">Authors Guidelines</h3>
      <div class="text-gray-600 leading-relaxed text-justify space-y-4">
        <p>
          The ICDSAIA 2026 follows a double-blind review process, which means the papers must be submitted without the
          authors’ names and affiliations. The authors should use the
          Springer format with a single column and a maximum of 15 pages (including references) during the paper
          submission.
        </p>
        <p>
          Authors must prepare their manuscripts using the official Springer template. Detailed formatting guidelines and
          templates are available at:<br>
          <a href="https://www.springer.com/gp/computer-science/lncs/conference-proceedings-guidelines" target="_blank"
            rel="noopener noreferrer"
            class="text-primary hover:text-primary-dark underline break-all">https://www.springer.com/gp/computer-science/lncs/conference-proceedings-guidelines</a>
        </p>
        <p>
          Please ensure that the submitted paper strictly follows the formatting requirements.
        </p>

        <h4 class="text-lg font-semibold text-gray-900 mb-2">Publication</h4>
        <p>
          Accepted and presented papers of ICDSAIA 2026 will be published in the Springer conference proceedings series,
          subject to Springer’s publication policies and quality requirements.
        </p>
        <ul class="list-disc pl-6 space-y-2">
          <li>
            <strong class="text-gray-900">Top 47 papers:</strong> will be published in the Communications in Computer and
            Information Science (CCIS) series, which is Scopus indexed.
          </li>
          <li>
            <strong class="text-gray-900">The remaining accepted and presented papers:</strong> will be published in the
            Advances in Computer Science and Applied Research (ACSAR) series, which is indexed by SpringerLink and Google
            Scholar.
          </li>
        </ul>
        <p>
          All papers will be subject to the conference review process and Springer’s publication policies and quality
          requirements.
        </p>
        <p>
          Selected outstanding papers may be invited to submit extended versions for potential publication opportunities
          in special issues of relevant journals following an additional peer-review process.
        </p>
      </div>

      <h3 class="text-2xl font-bold text-primary mb-4 mt-8">Submission Guidelines</h3>
      <div class="text-gray-600 leading-relaxed text-justify space-y-6">
        <div>
          <h4 class="text-lg font-semibold text-gray-900 mb-2">Where to Submit</h4>
          <p>
            All contributions to ICDSAIA 2026 have to be submitted via CMT. All submissions must be done electronically
            through the submission service at:<br>
            <a href="https://cmt3.research.microsoft.com/ICDSAIA2026/Submission/Index" target="_blank"
              rel="noopener noreferrer"
              class="text-primary hover:text-primary-dark underline break-all">https://cmt3.research.microsoft.com/ICDSAIA2026/Submission/Index</a>
          </p>
        </div>
        <div>
          <h4 class="text-lg font-semibold text-gray-900 mb-2">How to Submit</h4>
          <p>
            Follow the authors’ guidelines and prepare your paper in the Springer format using LaTeX or Microsoft Word,
            and produce a single PDF file. You need to log in to the CMT
            website to upload the paper for submission to ICDSAIA 2026.
          </p>
          <p>
            Detailed formatting instructions and templates are available at:<br>
            <a href="https://www.springer.com/gp/computer-science/lncs/conference-proceedings-guidelines" target="_blank"
              rel="noopener noreferrer"
              class="text-primary hover:text-primary-dark underline">https://www.springer.com/gp/computer-science/lncs/conference-proceedings-guidelines</a>
          </p>
        </div>
      </div>

      <h3 class="text-2xl font-bold text-primary mb-4 mt-8">Acknowledgement</h3>
      <p class="text-gray-600 leading-relaxed text-justify">
        The Microsoft CMT service was used for managing the peer-reviewing process for this conference. This service was
        provided for free by Microsoft and they bore all expenses,
        including costs for Azure cloud services as well as for software development and support.
      </p>
    </div>
  </section>
@endsection