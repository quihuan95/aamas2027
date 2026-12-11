@extends('layouts.wizard',['stage'=>$step])
@section('heading',$section[1])
@section('form')
@php($i=1)
@if($errors->any())<ul role="alert">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
@if($step===5 && $saved->has(4))<p>Extra Paper Registration × {{ $saved->get(4)["extra_paper"] ?? 0 }}</p>@endif
<form enctype="multipart/form-data" method="post" action="{{ route('draft.save', ['step'=>$step,'lang'=>$lang]) }}">
@csrf
@if($step===4)
@include('registration.accepted-papers')
@elseif($step===5)
@include('registration.package-options')
@elseif($step===6)
@include('registration.optional-services')
@elseif($step===7)
@include('registration.logistics')
@elseif($step===8)
@include('registration.billing')
@endif
@foreach($section[2] as $key=>$field)
@continue($step===4 || $step>=6 || ($step===5 && $key==='package'))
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

@endsection
