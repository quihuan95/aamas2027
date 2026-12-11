@php($vi = $lang === 'vi')
@if($vi)<h2>Bài báo đã được chấp nhận</h2>@endif
<p>{{ $vi ? 'Mỗi đăng ký bao gồm tối đa hai bài trước khi áp dụng phí bài bổ sung.' : 'A registration can cover up to two papers before Extra Paper Registration applies.' }}</p>
<div class="paper-list">
@forelse($papers as $paper)
    @php($locked = $paper->registered_by_email && $paper->registered_by_email !== session('delegate_email'))
    <label class="paper-row">
        <input type="checkbox" role="switch" class="delegate-switch" name="selected[]" value="{{ $paper->paper_id }}" @disabled($locked) @checked(!$locked && in_array($paper->paper_id,$saved->get(4,[])['selected'] ?? []))>
        <strong class="paper-id">{{ $paper->paper_id }}</strong>
        <span class="paper-details"><strong>{{ $paper->title }}</strong><span>{{ $paper->track === 'main' ? 'Main Track' : Str::headline($paper->track) }}</span></span>
        <span class="paper-status">{{ $locked ? ($vi ? 'Đã đăng ký bởi ' : 'Registered by ').($paper->owner_name ?: ($vi ? 'đồng tác giả' : 'a co-author')) : ($paper->registered_by_email ? ($vi ? 'Bạn đã đăng ký' : 'Registered by you') : ($vi ? 'Có thể chọn' : 'Available')) }}</span>
    </label>
@empty
    <p>{{ $vi ? 'Chưa có bài báo nào liên kết với email đã xác thực của bạn.' : 'No accepted papers are linked to your verified email.' }}</p>
@endforelse
</div>
<p class="paper-note">{{ $vi ? 'Bài đã được đồng tác giả đăng ký sẽ bị khóa. Bạn không cần chọn lại bài đó.' : 'A paper already covered by another co-author is locked and does not need to be selected again.' }}</p>
<details class="paper-help" @if(filled($saved->get(4,[])['paper_ids'] ?? null) || filled($saved->get(4,[])['presenters'] ?? null)) open @endif>
    <summary>{{ $vi ? 'Không tìm thấy bài? Tra mã bài hoặc yêu cầu kiểm tra email.' : "Can't find your paper? Search by Paper ID or request an email match review." }}</summary>
    @if($papers->isNotEmpty())
    <label>{{ $vi ? 'Tìm mã trong danh sách của bạn' : 'Find an ID in your list' }}<input type="search" data-paper-search></label>
    <p data-paper-empty hidden>{{ $vi ? 'Không tìm thấy mã bài trong danh sách.' : 'No matching ID in your list.' }}</p>
    @endif
    @foreach($section[2] as $key=>$field)
    <label>{{ $field[$vi ? 1 : 0] }}<textarea name="{{ $key }}" maxlength="2000">{{ $saved->get(4,[])[$key] ?? '' }}</textarea></label>
    @endforeach
</details>
