@php
    $vi = app()->getLocale() === 'vi';
    $orcid = old('orcid', $profile?->orcid);
@endphp
<label>ORCID iD<input type="text" name="orcid" placeholder="0000 0002 1825 0097" maxlength="19" spellcheck="false" value="{{ is_string($orcid) ? str_replace('-', ' ', $orcid) : '' }}"></label>
<label>{{ $vi ? 'Bạn có tham dự Gala Dinner?' : 'Will you attend the Gala Dinner?' }} <span class="required-mark" aria-hidden="true">*</span>
    <select name="gala_dinner" required><option value="">—</option>
        @foreach(['yes'=>__('Yes'), 'no'=>__('No')] as $value=>$label)
            <option value="{{ $value }}" @selected(old('gala_dinner', $profile?->gala_dinner) === $value)>{{ $label }}</option>
        @endforeach
    </select>
</label>
@foreach(config('profile_preferences') as $field => $choices)
    @php
        $diet = $field === 'dietary_requirements';
        $saved = $profile?->{$field} ?? ($diet ? ($legacyDiet ?? '') : ($legacyAccess ?? ''));
        $custom = filled($saved) && !array_key_exists($saved, $choices);
        $choice = old($field, $custom ? 'Other' : ($saved ?: 'None'));
    @endphp
    <div data-preference>
        <label>{{ $diet ? ($vi ? 'Chế độ ăn đặc biệt và dị ứng' : 'Dietary requirements and allergies') : ($vi ? 'Yêu cầu hỗ trợ tiếp cận' : 'Accessibility requirements') }}
            <select name="{{ $field }}" aria-controls="{{ $field }}-details">
                @foreach($choices as $value => $translation)
                    <option value="{{ $value }}" @selected($choice === $value)>{{ $vi ? $translation : $value }}</option>
                @endforeach
                <option value="Other" @selected($choice === 'Other')>{{ $vi ? 'Khác' : 'Other' }}</option>
            </select>
        </label>
        <div id="{{ $field }}-details" @if($choice !== 'Other') hidden @endif>
            <label>{{ $diet ? ($vi ? 'Mô tả chế độ ăn hoặc dị ứng' : 'Describe your dietary needs or allergies') : ($vi ? 'Mô tả hỗ trợ bạn cần' : 'Describe the support you need') }} <span class="required-mark" aria-hidden="true">*</span>
                @if($diet)
                    <input type="text" name="{{ $field }}_other" maxlength="1000" value="{{ old($field.'_other', $custom ? $saved : '') }}" @disabled($choice !== 'Other') @required($choice === 'Other')>
                @else
                    <textarea name="{{ $field }}_other" maxlength="1000" @disabled($choice !== 'Other') @required($choice === 'Other')>{{ old($field.'_other', $custom ? $saved : '') }}</textarea>
                @endif
            </label>
        </div>
    </div>
@endforeach
