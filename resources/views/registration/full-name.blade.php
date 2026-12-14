<label class="profile-full-name">{{ app()->getLocale() === 'vi' ? 'Họ và tên' : 'Full name' }} <span class="required-mark" aria-hidden="true">*</span>
    <input name="full_name" autocomplete="name" required maxlength="511"
           value="{{ old('full_name', $profile?->full_name ?? trim(($profile?->given_name ?? '').' '.($profile?->family_name ?? ''))) }}">
</label>
