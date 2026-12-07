@extends('layouts.app')
@section('content')
@php($i = $lang === 'vi' ? 1 : 0)
<section>
<nav aria-label="{{ $i ? 'Các bước đăng ký' : 'Registration steps' }}">
@foreach($sections as $n=>$item)
<a href="{{ route('draft.edit',['step'=>$n,'lang'=>$lang]) }}" @if($n===$step) aria-current="step" @endif>{{ $n }}. {{ $item[$i] }}</a>
@endforeach
</nav>
<h1>{{ $step }}/8 · {{ $section[$i] }}</h1>
@if($errors->any())<ul role="alert">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
@if($step>=5 && $saved->has(4))<p>Extra Paper Registration × {{ $saved->get(4)["extra_paper"] ?? 0 }}</p>@endif
@if($step===8)
@foreach($sections as $n=>$item)
@if($n<8)<details><summary>{{ $item[$i] }}</summary><dl>
@foreach($saved->get($n,[]) as $k=>$v)
@if(isset($item[2][$k]) && filled($v))<div><dt>{{ $item[2][$k][$i] }}</dt><dd>{{ $v }}</dd></div>@endif
@endforeach
</dl></details>@endif
@endforeach
<p>{{ $i ? 'Chưa mở thanh toán. Lưu nháp chưa giữ chỗ cho bài hoặc phòng khách sạn.' : 'Checkout is pending. Saving a draft does not reserve a paper or hotel room.' }}</p>
@endif
<form enctype="multipart/form-data" method="post" action="{{ route('draft.save', ['step'=>$step,'lang'=>$lang]) }}">
@csrf
@if($step===4)
@foreach($papers as $paper)
<label><input type="checkbox" name="selected[]" value="{{ $paper->paper_id }}" @checked(in_array($paper->paper_id,$saved->get(4,[])['selected']??[]))>{{ $paper->paper_id }} · {{ $paper->title }}</label>
@endforeach
@endif
@foreach($section[2] as $key=>$field)
@php($value=$saved->get($step,[])[$key] ?? ($key==='port'?'Nội Bài':''))
<label data-field="{{ $key }}">{{ $field[$i] }}
@switch($field[2])
@case('select')
<select name="{{ $key }}"><option value="">—</option>@foreach($field[3] as $choice)<option @selected($choice===$value)>{{ $choice }}</option>@endforeach</select>
@break
@case('textarea')<textarea name="{{ $key }}" maxlength="2000">{{ $value }}</textarea>@break
@case('checkbox')<input type="checkbox" name="{{ $key }}" value="1" @checked($value)>@break
@default<input type="{{ $field[2] }}" name="{{ $key }}" value="{{ $value }}" @required(($field[4]??'')==='required')>
@endswitch
</label>
@endforeach
@if($step===3)<label data-field="proof">{{ $i ? 'Minh chứng sinh viên hoặc hưu trí (PDF/JPG/PNG, tối đa 5 MB)' : 'Student or retired status evidence (PDF/JPG/PNG, up to 5 MB)' }}
<input type="file" name="proof" accept=".pdf,.jpg,.jpeg,.png"></label>@endif
<button>{{ $i ? 'Lưu nháp' : 'Save draft' }}</button>
</form>
</section>
@endsection
