<x-filament-panels::page>
<p>{{ DB::table('accepted_papers')->count() }} bài đã nhập.</p>
<form wire:submit="import">
<label>Danh sách CSV UTF-8 <input type="file" accept=".csv" wire:model="file" required></label>
<p>paper_id,title,track,paper_type,author_emails</p>
<p>Dùng main hoặc workshop cho track. Ngăn cách email đồng tác giả bằng dấu chấm phẩy.</p>
@foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
<x-filament::button type="submit" wire:loading.attr="disabled">Nhập danh sách</x-filament::button>
</form>
</x-filament-panels::page>
