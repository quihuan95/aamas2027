@php
    $vi = app()->getLocale() === 'vi';
    $orcid = old('orcid', $profile?->orcid ?? session('delegate_orcid'));
@endphp
<label>ORCID ID ({{ $vi ? 'không bắt buộc' : 'optional' }})<input type="text" name="orcid" placeholder="0000 0002 1825 0097" maxlength="19" spellcheck="false" value="{{ is_string($orcid) ? str_replace('-', ' ', $orcid) : '' }}"></label>
