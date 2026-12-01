# Checklist cổng đăng ký AAMAS 2027

[Đặc tả của BTC](https://docs.google.com/document/d/1QcROP_MoxUt05sJuSSDNqRRPF7a2udWUNV5qOhunfS8/edit?tab=t.0). Ô đã đánh dấu là phần đã kiểm tra. Các ô còn trống bao gồm công việc chưa triển khai hoặc chưa nghiệm thu.


## 1–3. Phạm vi, trách nhiệm và hành trình

- [x] Trang chủ và thông tin đăng ký EN/VI qua Laravel Blade
- [ ] Đo thời gian hoàn tất dưới 10 phút trên điện thoại và máy tính, kiểm WCAG 2.1 AA
- [ ] Phân quyền HBG vận hành, BTC duyệt ngoại lệ và giám sát; báo cáo tuần, quyết toán và bàn giao

## 4. Hạng vé, gói ngày, biểu phí

- [x] Hiển thị các gói Main và Workshop/Tutorial; công cụ gợi ý theo ba câu hỏi
- [ ] Cấu hình hạng Regular, Industry, Student/Retired, Local/LMIC và khách mời; DC theo danh sách
- [ ] Quản trị giá theo hạng × gói × Early/Late/On-site; hiển thị hạn AoE và Hà Nội
- [ ] Dinner, tour, đưa đón, thông tin người đi cùng và giới hạn tồn
- [ ] Mã giảm theo email, hạng/gói, hạn và số lượt
- [x] Hiển thị hai loại phòng JW Marriott
- [ ] Giữ phòng theo loại và từng đêm, trả quỹ sau 10 ngày, đổi/hủy, xuất rooming list

## 5. Quy tắc tác giả

- [ ] Nhập bổ sung CSV bài được nhận và email đồng tác giả
- [ ] R1–R6: track bắt buộc/tùy chọn, hạng được phủ, số bài, hạn AoE và duyệt sai khác email
- [ ] Tính Extra Paper, chọn người trình bày, chống phủ trùng và hiển thị trạng thái chờ tiền
- [ ] Nhắc 14/7/3/1 ngày; báo cáo bài chưa phủ; xử lý ngoại lệ trình bày

## 6. Tài khoản và biểu mẫu

- [x] OTP sáu số qua email, hết hạn 10 phút
- [x] Hồ sơ đại biểu được lưu nháp và khôi phục khi đăng nhập lại
- [ ] B3 minh chứng sinh viên PDF/JPG/PNG ≤5 MB, duyệt riêng và thu chênh lệch
- [ ] B4–B6 chọn bài, gói, workshop và dịch vụ; cập nhật tổng tiền từng bước
- [ ] B7 hậu cần, visa và lưu phiên bản cam kết; B8 rà soát, khóa giá, xuất hóa đơn
- [ ] Đăng ký nhóm, thanh toán chung, hóa đơn chung và E9 riêng cho từng người

## 7. Thanh toán và chứng từ

- [ ] Thẻ 3-D Secure, webhook xác thực, chống thanh toán trùng, thử lại
- [ ] SWIFT/VietQR, proforma, đối soát thiếu/thừa, giữ giá 10 ngày
- [ ] Biên lai PDF song ngữ, hóa đơn điện tử HBG, sửa thông tin trước phát hành

## 8. Visa

- [ ] Hộ chiếu mã hóa, kiểm hạn sáu tháng; duyệt yêu cầu thư trước thanh toán
- [ ] Thư song ngữ theo mẫu đã ký, QR xác thực công khai tối thiểu và hướng dẫn e-visa

## 9. My Registration

- [ ] Tải chứng từ; nâng gói trả chênh lệch và đổi workshop cùng ngày
- [ ] Phiên bản đơn, chuyển nhượng, hạ/hủy/hoàn theo chính sách; chặn mất phủ bài
- [ ] Khóa tự sửa ba ngày trước hội nghị

## 10. Email và check-in

- [ ] Mẫu E1–E11 song ngữ có thể sửa, lịch gửi và cấu hình email giao dịch
- [ ] In thẻ theo lô A–Z, QR chỉ chứa mã đăng ký; check-in offline theo ngày và đồng bộ
- [ ] Giấy chứng nhận sau check-in, khảo sát sau hội nghị

## 11. Quản trị

- [ ] Vai trò theo mục 11.1, xác thực hai lớp, nhật ký trước/sau
- [ ] Dashboard đăng ký, tài chính, phủ bài, hậu cần, phòng và hàng chờ
- [ ] Xuất CSV/XLSX theo quyền, báo cáo cuối cho BTC và IFAAMAS

## 12. Kỹ thuật và dữ liệu

- [ ] Kiểm tải 48 giờ cao điểm, quyền truy cập, thời hạn lưu/xóa và bàn giao dữ liệu

## 13. Nghiệm thu và triển khai

- [ ] Kiểm trình duyệt iPhone Safari, Android Chrome, desktop, Unicode và thư Gmail/Outlook
- [ ] Theo dõi mốc M−10, −8, −4, −2, −1 tuần, ngày M và M+4 tuần

### 13 kịch bản bắt buộc trên staging

- [ ] Regular, Main only, thẻ, Early => nhận E3, QR, biên lai.
- [ ] Tác giả 3 bài => hệ thống tự thêm 1 Extra Paper; trạng thái phủ đúng cả 3 bài.
- [ ] Hai đồng tác giả cùng một bài => người sau thấy "Đã được [Tên] đăng ký".
- [ ] Student tick bài main track => bị chặn, gợi ý nâng hạng.
- [ ] Chuyển khoản tạo ở ngày cuối Early, tiền về ngày thứ 8 => vẫn giá Early.
- [ ] Chuyển khoản quá 10 ngày => đơn hết hạn, dữ liệu còn, tạo lại được.
- [ ] Thanh toán thẻ thất bại rồi thử lại => không trừ tiền hai lần.
- [ ] Nâng từ Main lên Main + 2 ngày W/T sau Early => chỉ trả chênh lệch theo giá Late.
- [ ] Hủy đăng ký đang là đăng ký duy nhất phủ một bài => bị chặn, nêu lý do.
- [ ] Đăng ký nhóm 5 người, 1 hóa đơn => mỗi người nhận E9 và tự bổ sung hồ sơ.
- [ ] Cần thư mời, hộ chiếu hết hạn trước hội nghị + 6 tháng => cảnh báo; hộ chiếu hợp lệ => nhận E4, QR xác thực thư hoạt động.
- [ ] Check-in khi mất mạng 10 phút => quét vẫn ghi nhận, đồng bộ lại đủ.
- [ ] Đặt Deluxe Lake View đúng đêm đã hết quỹ => hệ thống báo hết phòng và gợi ý Deluxe; đơn chuyển khoản quá 10 ngày => phòng được trả về quỹ.

### Đầu vào cần BTC/HBG chốt

Giá, hạn thực tế, phương án R3, quỹ phòng và chính sách hoàn, ngân hàng/cổng thẻ, mẫu thư và chữ ký. Tài liệu dẫn tới mục 13.3 nhưng tab được cung cấp kết thúc tại 13.2.


## Bằng chứng kiểm tra

- Herd trả HTTP 200 cho trang chủ EN/VI, trang phí và hồ sơ tiếng Việt. Vite build thành công.
- DelegateAccessTest chạy trên SQLite với mailer kiểm thử, đạt 13 assertions cho mã hết hạn, gửi lại, đăng nhập, lưu và đọc lại hồ sơ. Local dùng MAIL_MAILER=log; giao thư thật còn chờ nghiệm thu.

### Đối chiếu backlog AAM-01–13

- [x] AAM-02 (một phần) — trang phí nêu quyền lợi gói, FAQ và liên kết visa/hủy. Khi có AAMAS_EARLY_DATE, hiển thị hạn AoE, giờ Hà Nội và đồng hồ đếm ngược. BTC chưa cung cấp hạn thật.
- [x] AAM-03 (một phần) — hồ sơ bước 2 có danh sách quốc gia ISO, kiểm định dạng ORCID, xem trước tên trên thẻ và lưu nháp theo email đã xác minh.
- [ ] AAM-03 — gợi ý cơ quan ROR, luồng bước 3–8 và tính tổng tiền theo cấu hình duyệt.
- [ ] AAM-01, AAM-04–13 — các tiêu chí hoàn thành theo đặc tả vẫn đang mở. Chạy thử với tiền thật và phát hành chứng từ cần cấu hình được phê duyệt.
- Kiểm tra: DelegateAccessTest đạt 2 test, 23 assertions; Vite build thành công. Hạn 2027-04-03 chỉ dùng trong test quy đổi múi giờ.