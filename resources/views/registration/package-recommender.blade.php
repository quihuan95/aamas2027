<article class="package-recommender" data-package-recommender aria-labelledby="package-recommender-title">
<h2 id="package-recommender-title">{{ __('Find your attendance package') }}</h2>
<label for="main">{{ __('Will you attend the main conference?') }}</label>
<select class="rounded border bg-white p-2" id="main"><option value="1">{{ __('Yes') }}</option><option value="0">{{ __('No') }}</option></select>
<label for="days">{{ __('How many workshop or tutorial days will you attend?') }}</label>
<select class="rounded border bg-white p-2" id="days"><option>0</option><option>1</option><option>2</option></select>
<label for="paper">{{ __('Will you register a main-track paper?') }}</label>
<select class="rounded border bg-white p-2" id="paper"><option value="0">{{ __('No') }}</option><option value="1">{{ __('Yes') }}</option></select>
<p><strong><output id="result" aria-live="polite"></output></strong></p></article>
