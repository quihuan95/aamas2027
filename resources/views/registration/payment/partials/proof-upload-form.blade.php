@if ($registration->isPaid())
  <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-900 mb-8">
    Your payment has been confirmed by the EAUT accounting team. No further action is needed.
  </div>
@else
  <form action="{{ $registration->bankTransferProofUploadUrl() }}" method="post" enctype="multipart/form-data"
    class="rounded-lg border border-green-200 bg-green-50 p-4 space-y-3 mb-8">
    @csrf
    <label for="bank_transfer_proof" class="block text-sm font-semibold text-green-900">
      Upload Proof of Bank Transfer (receipt / screenshot) *
    </label>
    @if ($registration->bank_transfer_proof_path)
      <p class="flex items-center gap-1.5 text-sm font-semibold text-green-800">
        <span class="material-symbols-outlined text-lg">task_alt</span>
        Proof of payment received
        (<a href="{{ $registration->bankTransferProofDocumentUrl() }}" target="_blank" rel="noopener" class="underline">view file</a>).
      </p>
      <p class="text-sm text-green-800/80">If you need to change it, upload a new file below – it will replace the current one.</p>
    @else
      <p class="text-sm text-green-800/80">
        After making the transfer, upload your payment receipt or screenshot here.
        You can also come back later using the link in your confirmation email.
      </p>
    @endif
    <input type="file" name="bank_transfer_proof" id="bank_transfer_proof"
      accept=".jpg,.jpeg,.png,.pdf" required
      class="block w-full text-sm file:mr-3 file:rounded-md file:border-0 file:bg-green-600 file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-white hover:file:bg-green-700">
    <p class="text-xs text-green-700/70">Allowed file formats: .jpg, .jpeg, .png, .pdf (max 5 MB)</p>
    @error('bank_transfer_proof')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
    <button type="submit"
      class="inline-flex items-center justify-center rounded-lg bg-green-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-green-700">
      Upload proof
    </button>
  </form>
@endif
