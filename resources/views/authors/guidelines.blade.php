@extends('layouts.app')

@section('title', 'Submission Guidelines - ICDSAIA 2026')

@section('content')
  @php
    $springerGuidelines = 'https://www.springer.com/gp/computer-science/lncs/conference-proceedings-guidelines';
    $cmtSubmit = 'https://cmt3.research.microsoft.com/ICDSAIA2026/Submission/Index';
    $cmtManage = 'https://cmt3.research.microsoft.com/ICDSAIA2026';
    $supportEmail = config('registration.support_email');
  @endphp
  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold text-gray-900 mb-8">Submission Guidelines</h1>

      <h2 class="text-2xl font-bold text-primary mb-4">1. Initial Paper Submission</h2>
      <p class="text-gray-600 leading-relaxed mb-3">
        <strong>Where to submit:</strong>
        <a href="{{ $cmtSubmit }}" target="_blank" rel="noopener noreferrer" class="text-primary underline">Microsoft CMT – ICDSAIA 2026</a>
      </p>
      <ul class="list-disc list-inside space-y-2 pl-1 text-gray-600 leading-relaxed mb-4 max-w-4xl">
        <li>All papers must be submitted electronically through the Microsoft CMT system.</li>
        <li>ICDSAIA 2026 follows a double-blind review process. The submitted manuscript must not contain the authors’ names or affiliations.</li>
        <li>Prepare the manuscript in English using the official Springer proceedings format.</li>
        <li>Use the official Springer Microsoft Word or LaTeX template.</li>
        <li>Use a single-column format.</li>
        <li>The maximum length for the initial submission is 15 pages, including references.</li>
        <li>Submit a single PDF file through CMT.</li>
        <li>Authors must log in to CMT and upload the paper through the ICDSAIA 2026 submission portal.</li>
      </ul>
      <p class="text-gray-600 leading-relaxed mb-8 max-w-4xl">
        Springer formatting guidelines and templates:
        <a href="{{ $springerGuidelines }}" target="_blank" rel="noopener noreferrer" class="text-primary underline">Springer Conference Proceedings Guidelines</a>
      </p>

      <h2 class="text-2xl font-bold text-primary mb-4">2. Important Dates (GMT+7)</h2>
      <div class="overflow-x-auto border border-gray-200 mb-8 max-w-3xl">
        <table class="min-w-full divide-y divide-gray-200 text-sm text-gray-600">
          <thead class="bg-primary/5">
            <tr>
              <th class="px-4 py-3 text-left font-semibold text-gray-900">Milestone</th>
              <th class="px-4 py-3 text-left font-semibold text-gray-900">Date</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white">
            <tr>
              <td class="px-4 py-3">Submission Deadline</td>
              <td class="px-4 py-3 font-medium text-gray-900">30 July 2026</td>
            </tr>
            <tr>
              <td class="px-4 py-3">Notification of Acceptance</td>
              <td class="px-4 py-3 font-medium text-gray-900">24 September 2026</td>
            </tr>
            <tr>
              <td class="px-4 py-3">Revised Manuscript Deadline</td>
              <td class="px-4 py-3 font-medium text-gray-900">30 September 2026</td>
            </tr>
            <tr>
              <td class="px-4 py-3">Final Decision for Revised Papers</td>
              <td class="px-4 py-3 font-medium text-gray-900">02 October 2026</td>
            </tr>
            <tr>
              <td class="px-4 py-3">Camera-Ready Submission</td>
              <td class="px-4 py-3 font-medium text-gray-900">05 October 2026</td>
            </tr>
            <tr>
              <td class="px-4 py-3">Conference</td>
              <td class="px-4 py-3 font-medium text-gray-900">09–10 December 2026</td>
            </tr>
          </tbody>
        </table>
      </div>

      <h2 class="text-2xl font-bold text-primary mb-4">3. Revision for Conditionally Accepted Papers</h2>
      <ul class="list-disc list-inside space-y-2 pl-1 text-gray-600 leading-relaxed mb-4 max-w-4xl">
        <li>Revise the manuscript in accordance with all substantive reviewer comments and suggestions.</li>
        <li>Show all substantive changes made in response to the reviewers in red text in the revised manuscript.</li>
        <li>Prepare a separate “Response to Reviewers” document using the ICDSAIA 2026 Response to Reviewers Form.</li>
        <li>Address each substantive reviewer comment or requested revision and provide a clear author response.</li>
        <li>Indicate where each change appears in the revised manuscript, such as the page, section, figure, or table.</li>
        <li>Keep the numbering/order of reviewer comments consistent with the review reports where possible.</li>
        <li>Upload the revised manuscript and the Response to Reviewers document as separate files in CMT.</li>
        <li>Ensure that the similarity score is below 15%.</li>
      </ul>
      <p class="text-gray-600 leading-relaxed mb-2 max-w-4xl">
        <strong>Revision deadline:</strong> 30 September 2026
      </p>
      <p class="text-gray-600 leading-relaxed mb-8 max-w-4xl">
        CMT – Revision / Submission Management:
        <a href="{{ $cmtManage }}" target="_blank" rel="noopener noreferrer" class="text-primary underline">ICDSAIA 2026 CMT – Manage Submissions</a>
      </p>

      <h2 class="text-2xl font-bold text-primary mb-4">4. Camera-Ready Submission</h2>
      <p class="text-gray-600 leading-relaxed mb-3 max-w-4xl">
        <strong>Camera-ready deadline:</strong> 05 October 2026
      </p>
      <ul class="list-disc list-inside space-y-2 pl-1 text-gray-600 leading-relaxed mb-4 max-w-4xl">
        <li>The camera-ready manuscript must be written in English and follow the official Springer proceedings format.</li>
        <li>Use the official Springer Microsoft Word or LaTeX template.</li>
        <li>Incorporate all required reviewer revisions.</li>
        <li>Include the final and complete list of authors and affiliations.</li>
        <li>Carefully verify the paper title, author names and order, affiliations, corresponding author, email addresses, ORCID (if applicable), figures, tables, references, language, and formatting.</li>
        <li>The revised camera-ready version may use one additional page to accommodate reviewer comments.</li>
        <li>Ensure that the similarity score is below 15%.</li>
        <li>Late submissions will not be included in the conference proceedings.</li>
      </ul>
      <h3 class="text-lg font-semibold text-gray-900 mb-2">Required camera-ready files</h3>
      <ul class="list-disc list-inside space-y-2 pl-1 text-gray-600 leading-relaxed mb-4 max-w-4xl">
        <li>Final PDF file.</li>
        <li>Source file: the corresponding Microsoft Word file or complete LaTeX source package.</li>
        <li>Springer License-to-Publish form, completed and signed as required.</li>
        <li>Proof of conference registration/payment.</li>
        <li>Response to Reviewers document, for papers that underwent revision. This must be uploaded separately from the revised manuscript.</li>
      </ul>
      <p class="text-gray-600 leading-relaxed mb-8 max-w-4xl">
        Camera-ready submission:
        <a href="{{ $cmtManage }}" target="_blank" rel="noopener noreferrer" class="text-primary underline">CMT – Manage Submissions</a>
      </p>

      <h2 class="text-2xl font-bold text-primary mb-4">5. Registration Requirement</h2>
      <ul class="list-disc list-inside space-y-2 pl-1 text-gray-600 leading-relaxed mb-8 max-w-4xl">
        <li>At least one author of each accepted paper must complete a full conference registration before the camera-ready paper is uploaded.</li>
        <li>One registration covers one accepted paper.</li>
        <li>Registration is mandatory for publication in the conference proceedings.</li>
        <li>Registration fees are non-refundable.</li>
        <li>Failure to complete the required registration by the deadline will result in the paper not being included in the conference program and proceedings.</li>
      </ul>

      <h2 class="text-2xl font-bold text-primary mb-4">6. Copyright and License-to-Publish</h2>
      <ul class="list-disc list-inside space-y-2 pl-1 text-gray-600 leading-relaxed mb-4 max-w-4xl">
        <li>The corresponding author should complete the applicable Springer License-to-Publish form on behalf of the authors, following Springer’s instructions.</li>
        <li>The paper title and author list in the License-to-Publish form must correspond exactly to the final camera-ready paper.</li>
        <li>Once the files have been submitted to Springer, changes to authorship may no longer be possible.</li>
      </ul>
      <p class="text-gray-600 leading-relaxed mb-8 max-w-4xl">
        Springer author guidelines:
        <a href="{{ $springerGuidelines }}" target="_blank" rel="noopener noreferrer" class="text-primary underline">Springer Conference Proceedings Guidelines</a>
      </p>

      <h2 class="text-2xl font-bold text-primary mb-4">7. Presentation Requirement</h2>
      <ul class="list-disc list-inside space-y-2 pl-1 text-gray-600 leading-relaxed mb-3 max-w-4xl">
        <li>At least one author of each accepted paper must present the paper at ICDSAIA 2026.</li>
        <li>Papers that are not presented at the conference will not be included in the official proceedings.</li>
      </ul>
      <p class="text-gray-600 leading-relaxed mb-1 max-w-4xl"><strong>Conference dates:</strong> 09–10 December 2026</p>
      <p class="text-gray-600 leading-relaxed mb-8 max-w-4xl"><strong>Venue:</strong> East Asia University of Technology, Hanoi, Vietnam</p>

      <h2 class="text-2xl font-bold text-primary mb-4">8. Invitation Letter for Visa Application</h2>
      <ul class="list-disc list-inside space-y-2 pl-1 text-gray-600 leading-relaxed mb-8 max-w-4xl">
        <li>
          Authors who require an invitation letter to support a visa application should email
          <a href="mailto:{{ $supportEmail }}" class="text-primary underline">{{ $supportEmail }}</a>
        </li>
        <li>Please provide proof of registration payment when requesting the invitation letter.</li>
      </ul>

      <h2 class="text-2xl font-bold text-primary mb-4">9. Submission Links</h2>
      <ul class="list-disc list-inside space-y-2 pl-1 text-gray-600 leading-relaxed max-w-4xl">
        <li>
          <a href="{{ $cmtSubmit }}" target="_blank" rel="noopener noreferrer" class="text-primary underline">Initial Submission – CMT</a>
        </li>
        <li>
          <a href="{{ $cmtManage }}" target="_blank" rel="noopener noreferrer" class="text-primary underline">Revision / Camera-Ready – CMT Manage Submissions</a>
        </li>
        <li>
          <a href="{{ $springerGuidelines }}" target="_blank" rel="noopener noreferrer" class="text-primary underline">Springer Conference Proceedings Guidelines</a>
        </li>
      </ul>
    </div>
  </section>
@endsection
