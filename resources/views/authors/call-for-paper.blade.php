@extends('layouts.app')

@section('title', 'Call For Paper - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold text-gray-900 mb-8">Call For Paper</h1>

      <x-call-for-paper-introduction />

      @php
        $honoraryChairs = [['name' => 'Dinh Van Thanh', 'country' => 'Vietnam'], ['name' => 'Annalu Waller', 'country' => 'UK']];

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
      <x-chairs-section title="Organizing Chairs" :members="$organizingChairs" />

      <h3 class="text-2xl font-bold text-primary mb-4 mt-8">The main Topics of Interest but not Limited to the Following</h3>
      <ul class="list-disc list-inside space-y-2 pl-4 text-gray-600 leading-relaxed">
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

      <h3 class="text-2xl font-bold text-primary mb-4 mt-8">Important Dates</h3>
      <ul class="list-disc list-inside space-y-2 pl-4 text-gray-600 leading-relaxed">
        <li><span class="font-bold">Submission Deadline:</span> 15 June 2026</li>
        <li><span class="font-bold">Notification of Acceptance:</span> 15 September 2026</li>
        <li><span class="font-bold">Camera-Ready Submission:</span> 15 October 2026</li>
        <li><span class="font-bold">Conference Date & Place:</span> 9-10 December, Hanoi, Vietnam</li>
      </ul>

      <h3 class="text-2xl font-bold text-primary mb-4 mt-8">Submission and Review</h3>
      <p class="text-gray-600 leading-relaxed text-justify">
        The ICDSAIA-2026 follows a double-blind review process, which means the papers must be submitted without the authors' names and affiliations. The reference list should not
        include papers that indicate the authors of the papers. All submissions will be reviewed based on originality, contribution to the field, technical and presentation
        qualities, and relevance to the conference. At least three experts will review each submitted paper.
      </p>

      <h3 class="text-2xl font-bold text-primary mb-4 mt-8">Paper Format and Length</h3>
      <p class="text-gray-600 leading-relaxed text-justify">
        The Springer LNCS format with a single column and a maximum of 15 pages (including references) during the paper submission. One page is allowed to care for the reviewer's
        comments during the revised camera-ready submission without charge. Submission must not have been published or under consideration for publication elsewhere. All
        contributions to ICDSAIA 2026 must be submitted electronically in PDF format via the CMT. The link will be available soon on the conference website.
      </p>
      <p class="text-gray-600 leading-relaxed text-justify">
        Extended papers can be published in the following journals: Springer Nature Computer Science (SNCS), Artificial Intelligence and Applications (AIA), and IET-Image Processing.
      </p>

      <h3 class="text-2xl font-bold text-primary mb-4 mt-8">Contact Information</h3>
      <p class="text-gray-600 leading-relaxed text-justify">
        For further inquiries, please contact: <a href="mailto:info@icdsaia2026.org" class="text-primary hover:text-primary-dark">info@icdsaia2026.org</a>, <a href="https://www.icdsaia2026.org" class="text-primary hover:text-primary-dark">www.icdsaia2026.org</a>
      </p>
      <p class="text-gray-600 leading-relaxed text-justify mt-4">
        We look forward to receiving your submissions and welcoming you to ICDSAIA 2026!
      </p>
    </div>
  </section>
@endsection
