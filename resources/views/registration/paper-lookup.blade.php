<form method="post" action="{{ route('papers.lookup',['lang'=>$lang]) }}">
@csrf
<label>{{ $lang==='vi' ? 'Tra cứu bằng email tác giả, mã bài hoặc tên bài đầy đủ' : 'Look up a paper by author email, paper ID or full title' }}
<input name="lookup" maxlength="1000" required type="search"></label>
<button>{{ $lang==='vi' ? 'Tra cứu bài báo' : 'Find paper' }}</button>
</form>
@if(session()->has('paper_matches'))
<div role="status">@forelse(session('paper_matches') as $match)
<p><strong>{{ $match['paper_id'] }}</strong> · {{ $match['title'] }}</p>
@empty<p>{{ $lang==='vi' ? 'Không tìm thấy bài phù hợp.' : 'No matching paper found.' }}</p>
@endforelse</div>
@endif
