@extends('layouts.app')

@section('title', 'Camera-Ready Submission Guidelines - ICDSAIA 2026')

@section('content')
  @php
    $springerGuidelines = 'https://www.springer.com/gp/computer-science/lncs/conference-proceedings-guidelines';
    $cmtSubmit = 'https://cmt3.research.microsoft.com/ICDSAIA2026/Submission/Index';
    $cmtManage = 'https://cmt3.research.microsoft.com/ICDSAIA2026/Submission/Manage';
    $licenseToPublish = 'https://view.officeapps.live.com/op/view.aspx?src=https%3A%2F%2Fcms-resources.apps.public.k8s.springernature.io%2Fspringer-cms%2Frest%2Fv1%2Fcontent%2F27851900%2Fdata%2FLicense-to-Publish%2520Form%2C%2520Default%2520Word%2520Switzerland&wdOrigin=BROWSELINK';
    $supportEmail = config('registration.support_email');
  @endphp
  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold text-gray-900 mb-8">Camera-Ready Submission Guidelines</h1>

      <h2 class="text-2xl font-bold text-primary mb-4">1. Important Dates</h2>
      <div class="overflow-x-auto border border-gray-200 mb-8 max-w-3xl">
        <table class="min-w-full divide-y divide-gray-200 text-sm text-gray-600">
          <thead class="bg-primary/5">
            <tr>
              <th class="px-4 py-3 text-left font-semibold text-gray-900">Milestone</th>
              <th class="px-4 py-3 text-left font-semibold text-gray-900">Date (GMT+7)</th>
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

      <h2 class="text-2xl font-bold text-primary mb-4">2. Camera-Ready Submission</h2>
      <p class="text-gray-600 leading-relaxed mb-3 max-w-4xl">
        <strong>Camera-ready deadline:</strong> 05 October 2026
      </p>
      <ul class="list-disc list-inside space-y-2 pl-1 text-gray-600 leading-relaxed mb-4 max-w-4xl">
        <li>
          The camera-ready manuscript must be written in English and follow the official
          <a href="{{ $springerGuidelines }}" target="_blank" rel="noopener noreferrer" class="text-primary underline">Springer proceedings format</a>.
        </li>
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
        <li>
          <a href="{{ $licenseToPublish }}" target="_blank" rel="noopener noreferrer" class="text-primary underline">Springer License-to-Publish form</a>, completed and signed as required.
        </li>
        <li>Proof of conference registration/payment.</li>
      </ul>
      <p class="text-gray-600 leading-relaxed mb-8 max-w-4xl">
        Camera-ready submission:
        <a href="{{ $cmtManage }}" target="_blank" rel="noopener noreferrer" class="text-primary underline">CMT – Manage Submissions</a>
      </p>

      <h2 class="text-2xl font-bold text-primary mb-4">3. Registration Requirement</h2>
      <ul class="list-disc list-inside space-y-2 pl-1 text-gray-600 leading-relaxed mb-8 max-w-4xl">
        <li>At least one author of each accepted paper must complete a full conference registration before the camera-ready paper is uploaded.</li>
        <li>One registration covers one accepted paper.</li>
        <li>Registration is mandatory for publication in the conference proceedings.</li>
        <li>Registration fees are non-refundable.</li>
        <li>Failure to complete the required registration by the deadline will result in the paper not being included in the conference program and proceedings.</li>
      </ul>

      <h2 class="text-2xl font-bold text-primary mb-4">4. Copyright and License-to-Publish</h2>
      <ul class="list-disc list-inside space-y-2 pl-1 text-gray-600 leading-relaxed mb-4 max-w-4xl">
        <li>
          The corresponding author should complete the applicable
          <a href="{{ $licenseToPublish }}" target="_blank" rel="noopener noreferrer" class="text-primary underline">Springer License-to-Publish form</a>
          on behalf of the authors, following Springer’s instructions.
        </li>
        <li>The paper title and author list in the License-to-Publish form must correspond exactly to the final camera-ready paper.</li>
        <li>Once the files have been submitted to Springer, changes to authorship may no longer be possible.</li>
      </ul>
      <p class="text-gray-600 leading-relaxed mb-8 max-w-4xl">
        Springer author guidelines:
        <a href="{{ $springerGuidelines }}" target="_blank" rel="noopener noreferrer" class="text-primary underline">Springer Conference Proceedings Guidelines</a>
      </p>

      <h2 class="text-2xl font-bold text-primary mb-4">5. Presentation Requirement</h2>
      <ul class="list-disc list-inside space-y-2 pl-1 text-gray-600 leading-relaxed mb-3 max-w-4xl">
        <li>At least one author of each accepted paper must present the paper at ICDSAIA 2026.</li>
        <li>Papers that are not presented at the conference will not be included in the official proceedings.</li>
      </ul>
      <p class="text-gray-600 leading-relaxed mb-1 max-w-4xl"><strong>Conference dates:</strong> 09–10 December 2026</p>
      <p class="text-gray-600 leading-relaxed mb-8 max-w-4xl"><strong>Venue:</strong> East Asia University of Technology, Hanoi, Vietnam</p>

      <h2 class="text-2xl font-bold text-primary mb-4">6. Invitation Letter for Visa Application</h2>
      <ul class="list-disc list-inside space-y-2 pl-1 text-gray-600 leading-relaxed mb-8 max-w-4xl">
        <li>
          Authors who require an invitation letter to support a visa application should email
          <a href="mailto:{{ $supportEmail }}" class="text-primary underline">{{ $supportEmail }}</a>
        </li>
        <li>Please provide proof of registration payment when requesting the invitation letter.</li>
      </ul>

      <h2 class="text-2xl font-bold text-primary mb-4">7. Submission Links</h2>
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
