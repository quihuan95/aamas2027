@php
    $vi = app()->getLocale() === 'vi';
    $policy = \App\Support\RegistrationPricing::settings();
    $refundRate = $policy['refund_percent'];
    $fee = $refundRate === null ? ($vi ? '8% (dự kiến)' : 'proposed 8%') : $refundRate.'%';
    $before = $vi ? 'Trước hạn Early' : 'Before Early deadline';
    $after = $vi ? 'Sau hạn Early' : 'After Early deadline';
@endphp
@if($refundRate === null)
    <p class="policy-status">{{ $vi ? 'Chính sách dự kiến, mức phí xử lý 8% đang chờ duyệt.' : 'Proposed terms. The 8% processing fee awaits approval.' }}</p>
@endif
<div class="refund-policy-table">
<table role="table" aria-label="{{ $vi ? 'Thay đổi và hoàn tiền' : 'Changes and refunds' }}">
    <colgroup><col class="policy-change-column"><col><col></colgroup>
    <thead role="rowgroup">
        <tr role="row">
            <th role="columnheader" scope="col">{{ $vi ? 'Thay đổi' : 'Change' }}</th>
            <th role="columnheader" scope="col">{{ $before }}</th>
            <th role="columnheader" scope="col">{{ $after }}</th>
        </tr>
    </thead>
    <tbody role="rowgroup">
@foreach(($vi ? [
['Nâng gói, thêm ngày hoặc vé','Trả chênh lệch','Trả chênh lệch theo giá hiện hành'],
['Đổi workshop cùng ngày, thêm bài còn suất','Miễn phí','Miễn phí'],
['Hạ gói','Hoàn chênh lệch trừ '.$fee,'Không hoàn'],
['Hủy toàn bộ','Hoàn trừ '.$fee,'Không hoàn'],
['Bị từ chối visa, có minh chứng','Hoàn trừ '.$fee,'Hoàn trừ '.$fee],
['Chuyển nhượng cùng hạng','Miễn phí','Miễn phí đến 7 ngày trước hội nghị'],
['Đổi phòng hoặc ngày ở','Nếu còn phòng, bù chênh lệch','Như trước, đến hạn đặt phòng'],
['Hủy phòng',$policy['hotel_terms'] ?: 'Chờ điều khoản khách sạn',$policy['hotel_terms'] ?: 'Chờ điều khoản khách sạn']
] : [
['Upgrade, add days or tickets','Pay the difference','Pay the difference at current rates'],
['Switch workshop on the same day, add a paper within allowance','Free','Free'],
['Downgrade','Difference less '.$fee.' fee','No refund'],
['Cancel registration','Refund less '.$fee.' fee','No refund'],
['Documented visa denial','Refund less '.$fee.' fee','Refund less '.$fee.' fee'],
['Transfer within category','Free','Free until seven days before conference'],
['Change room or dates','Subject to availability and price difference','Same, until booking deadline'],
['Cancel room',$policy['hotel_terms'] ?: 'Hotel terms pending',$policy['hotel_terms'] ?: 'Hotel terms pending']
]) as [$change, $beforeDeadline, $afterDeadline])
        <tr role="row">
            <th role="rowheader" scope="row">{{ $change }}</th>
            <td role="cell"><span class="policy-cell-label" aria-hidden="true">{{ $before }}</span>{{ $beforeDeadline }}</td>
            <td role="cell"><span class="policy-cell-label" aria-hidden="true">{{ $after }}</span>{{ $afterDeadline }}</td>
        </tr>
@endforeach
    </tbody>
</table>
</div>
@if($policy['student_refund_exempt'])
    <p>{{ $vi ? 'Hạng Student được miễn phí xử lý đối với các khoản đủ điều kiện hoàn.' : 'The processing fee is waived for eligible Student refunds.' }}</p>
@endif
<p class="policy-reminder">{{ $vi ? 'Đăng ký duy nhất giữ chỗ cho một bài không được hủy hoặc hạ xuống Student. Cổng tự sửa đóng 3 ngày trước hội nghị.' : 'The sole registration covering a paper cannot be cancelled or downgraded to Student. Self-service changes close three days before the conference.' }}</p>
