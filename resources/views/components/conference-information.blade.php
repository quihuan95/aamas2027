@php($lang = app()->getLocale())
<section class="conference-information" aria-labelledby="information-title">
  <h2 id="information-title">{{ __('Conference information') }}</h2>
  <dl class="information-links">
    @foreach(['authors' => 'presenters', 'travel' => 'hotel', 'help' => 'support', 'on-site' => 'certificate'] as $topic => $section)
      @php($entry = config("conference_guide.$topic.sections.$section"))
      <div>
        <dt>{{ config("conference_guide.$topic.label.$lang") }}</dt>
        <dd><a href="{{ route('conference.guide', [$topic, $section, 'lang' => $lang]) }}">{{ $entry[$lang][0] }}</a></dd>
      </div>
    @endforeach
  </dl>
</section>
