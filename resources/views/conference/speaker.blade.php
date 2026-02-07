@extends('layouts.app')

@section('title', 'Keynote Speaker - ICDSAIA 2026')

@section('content')
  @php
    $speakers = [
      [
        'image' => '44393.jpg',
        'imageAlt' => 'Prof. Umapada Pal',
        'name' => 'Prof. Umapada Pal',
        'affiliation' => 'Indian Statistical Institute',
        'topic' => 'will be updated',
        'biography' => 'Umapada Pal received his PhD from Indian Statistical Institute in 1997 and he did his Post Doctoral research at INRIA, France. From January 1997, he is a faculty member of Computer Vision and Pattern Recognition Unit of the Indian Statistical Institute, Kolkata. He was the former Head and at present he is a Professor of Computer Vision and Pattern Recognition Unit. He is also an Adjunct Professor of University of Technology Sydney, Australia. His fields of research interest are towards different pattern recognition and computer vision problems like Digital document analysis, Camera/video text processing, Biometrics, Image retrieval, Keyword spotting, Video analysis, Medical image analysis, Pose estimation, Image/video generation etc. He has published more than 520 research papers in various international journals, conference proceedings and edited volumes. He is a Fellow of International Association for Pattern Recognition (IAPR), Fellow of the Asia-Pacific Artificial Intelligence Association (AAIA), Fellow of the Indian National Academy of Engineering (INAE), fellow of the West Bengal Academy of Science and Technology etc. He is among the top two percent scientists in the world as listed by the Stanford University in 2020, 2021 as well as in the current year 2022.',
        'googleScholar' => 'https://scholar.google.com/citations?user=2_z_CogAAAAJ&hl=en',
      ],
      // [
      //   'image' => 'wataru.jpg',
      //   'imageAlt' => 'Wataru Oyama',
      //   'name' => 'Wataru Oyama',
      //   'affiliation' => 'will be updated',
      //   'topic' => 'will be updated',
      //   'biography' => 'will be updated'
      // ],
    ];
  @endphp

  <x-speaker-section title="Keynote Speakers" :speakers="$speakers" />
@endsection
