# AAMAS2027

Ứng dụng Laravel 12 phục vụ landing page tại `/`. Trang chủ dùng nội dung hội nghị và ảnh địa điểm từ AAMAS2027.

## Chạy local với Laravel Herd

Dùng PHP 8.3 và Composer. Với một bản sao mới, chạy các lệnh sau trong thư mục dự án bằng PowerShell.

```powershell
Copy-Item .env.example .env
composer install
php artisan key:generate
New-Item database/database.sqlite -ItemType File
php artisan migrate
```

Trong Herd, liên kết thư mục gốc của dự án với tên `aamas2027` và chọn PHP 8.3. Nếu Herd đã quản lý thư mục cha, có thể mở trực tiếp [trang chủ local](https://aamas2027.test). Khi dùng tên miền khác, cập nhật `APP_URL` trong `.env`.

Trang chủ dùng session và cache dạng tệp. CSS, JavaScript, phông chữ và hình ảnh được phục vụ trực tiếp từ `public/landing/`, nên có thể chạy ngay sau khi cài Composer.

## Chỉnh sửa và kiểm tra

- Route trang chủ nằm ở `routes/web.php`. Chỉnh từng phần trong `resources/views/components/`.
- Các trang thông tin hội nghị chạy trong cùng ứng dụng. Ảnh đối chiếu của bản giao diện ban đầu nằm ở `docs/research/`.
- Phiếu đăng ký nằm tại `/registration`. Trong local, người dùng có thể xem và lưu nháp. Ở môi trường triển khai, `AAMAS_REGISTRATION_OPEN` điều khiển việc công bố phiếu và `AAMAS_PAYMENTS_ENABLED` điều khiển việc nhận thanh toán.
- BTC cập nhật phí, Workshop/DC, quy tắc tác giả, ngày mở bán, quỹ phòng, email hỗ trợ và điều khoản trong trang Cấu hình ở `/admin`. Giá chưa nhập làm cho khoản mục chưa đủ điều kiện thanh toán.
- OTP, Google/ORCID, OnePay và chuyển khoản dùng cấu hình riêng của môi trường. Lịch Laravel chạy nhắc thanh toán chuyển khoản vào ngày 5 và ngày 9.
- Chạy `php artisan test` để kiểm tra ứng dụng. Đường dẫn `/up` dùng để kiểm tra phản hồi của Laravel.
