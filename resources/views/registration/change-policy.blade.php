@php($vi = app()->getLocale() === 'vi')
<p>{{ $vi ? 'Chính sách dự kiến, mức phí xử lý 8% đang chờ duyệt.' : 'Proposed terms. The 8% processing fee awaits approval.' }}</p>
<div class="policy-table"><table><thead><tr><th>{{ $vi ? 'Thay đổi' : 'Change' }}</th><th>{{ $vi ? 'Trước hạn Early' : 'Before Early deadline' }}</th><th>{{ $vi ? 'Sau hạn Early' : 'After Early deadline' }}</th></tr></thead><tbody>
@foreach(($vi ? [
['Nâng gói, thêm ngày hoặc vé','Trả chênh lệch','Trả chênh lệch theo giá hiện hành'],
['Đổi workshop cùng ngày, thêm bài còn suất','Miễn phí','Miễn phí'],
['Hạ gói','Hoàn chênh lệch trừ 8% (dự kiến)','Không hoàn'],
['Hủy toàn bộ','Hoàn trừ 8% (dự kiến)','Không hoàn'],
['Bị từ chối visa, có minh chứng','Hoàn trừ 8% (dự kiến)','Hoàn trừ 8% (dự kiến)'],
['Chuyển nhượng cùng hạng','Miễn phí','Miễn phí đến 7 ngày trước hội nghị'],
['Đổi phòng hoặc ngày ở','Nếu còn phòng, bù chênh lệch','Như trước, đến hạn đặt phòng'],
['Hủy phòng','Chờ điều khoản khách sạn','Chờ điều khoản khách sạn']
] : [
['Upgrade, add days or tickets','Pay the difference','Pay the difference at current rates'],
['Switch workshop on the same day, add a paper within allowance','Free','Free'],
['Downgrade','Difference less proposed 8% fee','No refund'],
['Cancel registration','Refund less proposed 8% fee','No refund'],
['Documented visa denial','Refund less proposed 8% fee','Refund less proposed 8% fee'],
['Transfer within category','Free','Free until seven days before conference'],
['Change room or dates','Subject to availability and price difference','Same, until booking deadline'],
['Cancel room','Hotel terms pending','Hotel terms pending']
]) as $row)<tr>@foreach($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>@endforeach
</tbody></table></div>
<p>{{ $vi ? 'Đăng ký duy nhất giữ chỗ cho một bài không được hủy hoặc hạ xuống Student. Cổng tự sửa đóng 3 ngày trước hội nghị.' : 'The sole registration covering a paper cannot be cancelled or downgraded to Student. Self-service changes close three days before the conference.' }}</p>
