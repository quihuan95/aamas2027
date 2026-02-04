@props(['title', 'members'])

<div>
  <h3 class="text-xl font-bold mb-3 mt-6 text-gray-600">{{ $title }}</h3>
  <ul class="list-disc list-inside space-y-2 pl-4 text-gray-600 leading-relaxed">
    @foreach ($members as $member)
      <li>{{ $member['name'] }} - {{ $member['country'] }}</li>
    @endforeach
  </ul>
</div>
