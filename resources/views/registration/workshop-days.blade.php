@php
    $programme = \App\Support\RegistrationPricing::settings();
@endphp
@foreach(['day_1','day_2'] as $offset=>$key)
    @php
        $day = $offset+1;
        $options = array_filter(array_map('trim',explode("\n",$programme['workshop_'.$day] ?? '')));
        $choice = old($key,$saved->get(5,[])[$key] ?? '');
    @endphp
    <label data-field="{{ $key }}">{{ $section[2][$key][$i] }}
        <select name="{{ $key }}"><option value="">—</option>
        @foreach(array_unique($options ?: array_filter([$choice,'2027-05-0'.($day+2)])) as $option)
            <option value="{{ $option }}" @selected($option === $choice)>{{ $option }}</option>
        @endforeach</select>
    </label>
@endforeach
