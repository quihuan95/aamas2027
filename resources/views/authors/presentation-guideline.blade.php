@extends('layouts.app')

@section('title', 'Presentation Guideline - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold text-gray-900 mb-4">Presentation Guidelines</h1>
      <p class="text-lg text-gray-600 leading-relaxed mb-10">
        All accepted papers must be presented at the conference and must have a poster, regardless of the presentation mode. Please follow the instructions below.
      </p>

      <div class="space-y-10 text-gray-600 leading-relaxed">
        <section>
          <h2 class="text-2xl font-bold text-primary mb-4">1. Presentation Requirements</h2>
          <ul class="list-disc space-y-3 pl-6">
            <li><strong class="text-gray-900">Presentation is mandatory:</strong> All accepted papers must be presented at the conference. Papers that are not presented will not be
              included in the conference proceedings.</li>
            <li><strong class="text-gray-900">Poster is mandatory:</strong> A poster must be prepared and submitted for every accepted paper, regardless of the presentation mode (oral
              or online).</li>
            <li><strong class="text-gray-900">On-site presentation is the standard mode:</strong> Authors are expected to present their papers in person at the conference.</li>
            <li><strong class="text-gray-900">Online presentation:</strong> Online presentation will only be considered in exceptional circumstances and requires prior approval from
              the Organizing Committee (OC). Submitting a request does not guarantee approval. Authors must receive explicit approval before presenting online.</li>
          </ul>
        </section>

        <section>
          <h2 class="text-2xl font-bold text-primary mb-4">2. Oral Presentation Guidelines</h2>
          <p class="mb-3">Authors assigned to oral presentations should prepare their presentation slides according to the following requirements:</p>
          <ul class="list-disc space-y-2 pl-6">
            <li><strong class="text-gray-900">Language:</strong> English.</li>
            <li><strong class="text-gray-900">Recommended length:</strong> 15–20 slides.</li>
            <li><strong class="text-gray-900">Slide format:</strong> 16:9 widescreen.</li>
            <li><strong class="text-gray-900">Font:</strong> Arial.</li>
            <li><strong class="text-gray-900">Presentation duration:</strong> 15 minutes, including Q&amp;A.</li>
          </ul>
          <p class="mt-3">Presenters are encouraged to organize their presentations clearly and concisely, covering the research objectives, methodology, main findings,
            contributions, and conclusions.</p>
        </section>

        <section>
          <h2 class="text-2xl font-bold text-primary mb-4">3. Poster Presentation Guidelines</h2>
          <p class="mb-3">All accepted papers must have a poster, regardless of whether the paper is presented orally or online.</p>
          <h3 class="text-lg font-semibold text-gray-900 mb-2">Poster requirements</h3>
          <ul class="list-disc space-y-2 pl-6 mb-6">
            <li><strong class="text-gray-900">Language:</strong> English.</li>
            <li><strong class="text-gray-900">Size:</strong> A0 (portrait orientation).</li>
            <li><strong class="text-gray-900">Format:</strong> PDF.</li>
            <li><strong class="text-gray-900">Font:</strong> Arial is recommended for readability.</li>
          </ul>
          <h3 class="text-lg font-semibold text-gray-900 mb-2">Poster Printing and Display</h3>
          <p class="mb-3">The Organizing Committee will print all posters free of charge and display them in the conference hall on the 6th floor (Vietnam Building).</p>
          <p class="mb-3">Each poster will be displayed during the plenary session scheduled immediately before the parallel session in which the corresponding paper is presented.
            Accordingly, there will be three poster display sessions: the morning and afternoon plenary sessions on 9 December, and the morning plenary session on 10 December.</p>
          <p>At least one author of each on-site paper must be present during the corresponding plenary session to present their poster, interact with other delegates and discuss
            their research.</p>
        </section>

        <section>
          <h2 class="text-2xl font-bold text-primary mb-4">4. Template and Presentation Submission</h2>
          <ul class="space-y-3 mb-5">
            <li><strong class="text-gray-900">Official presentation templates (oral slides and poster):</strong> <a
                href="https://drive.google.com/drive/u/2/folders/1XsYfY1z_uTht7bObsxBIM_1OJluZc6uo" target="_blank" rel="noopener noreferrer"
                class="text-primary underline">ICDSAIA2026 Templates – Google Drive</a></li>
            <li><strong class="text-gray-900">Presentation materials submission folder:</strong> <a
                href="https://drive.google.com/drive/u/2/folders/1132CctWYpyTetii1AICasPu2Atl8EQiO" target="_blank" rel="noopener noreferrer"
                class="text-primary underline">ICDSAIA2026 Presentation &amp; Poster – Google Drive</a></li>
            <li><strong class="text-gray-900">Submission deadline:</strong> 17:00, 1 December 2026 (GMT+7, Hanoi time).</li>
          </ul>
          <p class="mb-3">Please upload both files (oral presentation slides and poster) for each accepted paper, using the following file naming conventions:</p>
          <ul class="list-disc space-y-2 pl-6 mb-3">
            <li><strong class="text-gray-900">Oral presentation:</strong> <code class="rounded bg-gray-100 px-2 py-1 text-sm">PaperID_PresenterFullName_Oral.pptx</code></li>
            <li><strong class="text-gray-900">Poster:</strong> <code class="rounded bg-gray-100 px-2 py-1 text-sm">PaperID_PresenterFullName_Poster.pdf</code></li>
          </ul>
          <p>Please ensure that the Paper ID and presenter's full name are correct and that both files are uploaded successfully before the deadline.</p>
        </section>

        <section>
          <h2 class="text-2xl font-bold text-primary mb-4">5. Important Notes</h2>
          <ul class="list-disc space-y-3 pl-6">
            <li>Authors are responsible for ensuring that their presentation slides and poster are clear, readable and suitable for display.</li>
            <li>Certificates of Presentation will be issued only to authors who actually present their papers.</li>
            <li>Failure to present an accepted paper, without prior approval from the OC for an alternative arrangement, will result in exclusion from the conference proceedings.
            </li>
          </ul>
        </section>
      </div>
    </div>
  </section>
@endsection
