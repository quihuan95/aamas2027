@props([
    'name',
    'id' => null,
    'accept' => '.jpg,.jpeg,.png,.pdf',
    'variant' => 'green',
])

@php
    $buttonClasses = $variant === 'green'
        ? 'bg-green-600 hover:bg-green-700'
        : 'bg-gray-700 hover:bg-gray-800';
@endphp

<label class="flex w-full cursor-pointer items-center gap-3 has-[:disabled]:cursor-not-allowed has-[:disabled]:opacity-50">
  <input type="file" name="{{ $name }}" id="{{ $id ?? $name }}" accept="{{ $accept }}" data-file-input
    {{ $attributes->merge(['class' => 'peer sr-only']) }}>
  <span class="shrink-0 rounded-md px-3 py-1.5 text-sm font-medium text-white peer-focus-visible:ring-2 peer-focus-visible:ring-offset-2 peer-focus-visible:ring-green-500 {{ $buttonClasses }}">
    Choose file
  </span>
  <span data-file-name class="truncate text-sm text-gray-600">No file chosen</span>
</label>
