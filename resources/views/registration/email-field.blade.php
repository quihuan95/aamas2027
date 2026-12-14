<div>
    <label for="delegate-email">{{ app()->getLocale() === 'vi' ? 'Địa chỉ email' : 'Email address' }} <span class="required-mark" aria-hidden="true">*</span></label>
    <p id="delegate-email-hint">{{ app()->getLocale() === 'vi' ? 'Dùng đúng email bạn đã nộp bài / nộp đơn học bổng.' : 'Use the same email address you used to submit your paper or scholarship application.' }}</p>
    <input id="delegate-email" type="email" name="email" aria-describedby="delegate-email-hint" placeholder="name@university.edu" value="{{ old('email') }}" required autocomplete="email">
</div>
