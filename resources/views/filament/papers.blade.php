<x-filament-panels::page>
<div class="staff-workspace">
<p>{{ DB::table('accepted_papers')->count() }} bài đã nhập.</p>
<form wire:submit="import">
<label>Danh sách CSV UTF-8 <input type="file" accept=".csv" wire:model="file" required></label>
<details><summary>Định dạng tệp CSV</summary><p>paper_id,title,track,paper_type,author_emails</p>
<p>Có thể thêm cột cuối registered_by_email để ghi nhận tác giả đã đăng ký bài. Khi có cột này, ô trống sẽ bỏ trạng thái đã đăng ký.</p>
<p>Dùng main hoặc workshop cho track. Ngăn cách email đồng tác giả bằng dấu chấm phẩy.</p></details>
@foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
<x-filament::button type="submit" wire:loading.attr="disabled">Nhập danh sách</x-filament::button>
</form>
<h2>Yêu cầu xác minh tác giả</h2>
@forelse($reviews as $review)
    <div>{{ $review['email'] }} · {{ $review['paper_id'] }}
        <button type="button" wire:click="review(@js($review['email']),@js($review['paper_id']),true)">Duyệt</button>
        <button type="button" wire:click="review(@js($review['email']),@js($review['paper_id']),false)">Từ chối</button>
    </div>
@empty
    <p>Chưa có yêu cầu chờ duyệt.</p>
@endforelse
<section class="staff-records">
    <h2>Bài bắt buộc còn thiếu đăng ký đã xác nhận</h2>
    <p>Hiển thị tối đa 50 bài theo mã bài.</p>
    @forelse($uncovered as $paper)
        <p>{{ $paper->paper_id }} · {{ $paper->title }} ·
            {{ $paper->registered_by_email && (!$paper->transfer_hold_until || \Carbon\Carbon::parse($paper->transfer_hold_until)->isFuture()) ? 'Chờ thanh toán' : 'Chưa có người giữ chỗ' }}</p>
    @empty
        <p>Tất cả bài bắt buộc đã có đăng ký xác nhận.</p>
    @endforelse
</section>
</div>
</x-filament-panels::page>
