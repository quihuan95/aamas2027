<label>{{ $vi ? 'Tìm theo Paper ID (khi email không khớp)' : 'Find by Paper ID (when your email does not match)' }}
    <input form="paper-lookup" name="lookup" maxlength="255" required type="search">
</label>
<button form="paper-lookup">{{ $vi ? 'Tìm bài' : 'Find paper' }}</button>
@if(session()->has('paper_matches'))
    @forelse(session('paper_matches') as $match)
        <label><input type="checkbox" role="switch" class="delegate-switch" name="paper_ids" value="{{ $match['paper_id'] }}">
            {{ $match['paper_id'] }} · {{ $match['title'] }} — {{ $vi ? 'Yêu cầu BTC xác minh' : 'Request organiser review' }}</label>
    @empty
        <p role="status">{{ $vi ? 'Không tìm thấy mã bài.' : 'Paper ID not found.' }}</p>
    @endforelse
@endif
@if(!empty($draft['paper_ids']))
    <p>{{ $vi ? 'Mã bài đã gửi xác minh' : 'Paper IDs submitted for review' }}: {{ $draft['paper_ids'] }}</p>
@endif
