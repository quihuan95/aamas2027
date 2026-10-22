@if (session('success'))
  <div role="status" class="mb-8 flex items-start gap-3 rounded-xl border-2 border-green-500 bg-green-50 px-5 py-4 text-green-900 shadow-sm">
    <span class="material-symbols-outlined text-3xl text-green-600">check_circle</span>
    <div>
      <p class="text-lg font-bold">Upload successful</p>
      <p class="text-sm">{{ session('success') }}</p>
    </div>
  </div>
@endif
@if (session('error'))
  <div role="alert" class="mb-8 flex items-start gap-3 rounded-xl border-2 border-red-500 bg-red-50 px-5 py-4 text-red-900 shadow-sm">
    <span class="material-symbols-outlined text-3xl text-red-600">error</span>
    <p class="text-sm font-medium pt-1">{{ session('error') }}</p>
  </div>
@endif
@if (request('upload_error') === 'too_large')
  <div role="alert" class="mb-8 flex items-start gap-3 rounded-xl border-2 border-red-500 bg-red-50 px-5 py-4 text-red-900 shadow-sm">
    <span class="material-symbols-outlined text-3xl text-red-600">error</span>
    <div>
      <p class="text-lg font-bold">Upload failed</p>
      <p class="text-sm">The uploaded file is too large. Each file must be a JPG, PNG or PDF of at most 5 MB. Please choose a smaller file and submit again.</p>
    </div>
  </div>
@endif
@if ($errors->has('bank_transfer_proof'))
  <div role="alert" class="mb-8 flex items-start gap-3 rounded-xl border-2 border-red-500 bg-red-50 px-5 py-4 text-red-900 shadow-sm">
    <span class="material-symbols-outlined text-3xl text-red-600">error</span>
    <div>
      <p class="text-lg font-bold">Upload failed</p>
      <p class="text-sm">{{ $errors->first('bank_transfer_proof') }}</p>
    </div>
  </div>
@elseif ($errors->any())
  <div role="alert" class="mb-8 rounded-xl border-2 border-red-500 bg-red-50 p-5 text-red-900 shadow-sm">
    <div class="flex items-start gap-3">
      <span class="material-symbols-outlined text-3xl text-red-600 shrink-0">error</span>
      <div>
        <p class="text-base font-bold">Please correct the following errors before submitting:</p>
        <ul class="mt-2 list-disc list-inside text-sm space-y-1">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    </div>
  </div>
@endif

