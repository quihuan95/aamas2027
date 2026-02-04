@props(['members'])

<div>
  <h3 class="text-xl font-bold mb-3 mt-6 text-gray-600">Honorary Chairs</h3>
  <div class="flex flex-col gap-4">
    <div class="flex flex-col gap-4">
      @foreach($members as $member)
        <p class="text-gray-600 leading-relaxed rounded-sm p-4 border border-gray-200 flex w-fit gap-4 items-center justify-between">
          <span class="font-bold">• {{ $member['name'] }}</span> - <span>{{ $member['country'] }}</span>
        </p>
      @endforeach
    </div>
  </div>
</div>

