# AAMAS 2027 — Đặc tả triển khai cổng đăng ký

Nguồn: [Đặc tả Pipeline Đăng ký Đại biểu - AAMAS 2027](https://docs.google.com/document/d/1QcROP_MoxUt05sJuSSDNqRRPF7a2udWUNV5qOhunfS8/edit?tab=t.0). [Mockup được dẫn chiếu trong tài liệu](https://claude.ai/artifact/F2vjDNah7fJPJQojRVU7H6).

File này chuyển đặc tả thành backlog, quy tắc và tiêu chí nghiệm thu. Mã task và thứ tự phụ thuộc là cách tổ chức triển khai đề xuất. Luồng A–E được diễn giải từ bảng văn bản trong tài liệu. Mục 12 chỉ có yêu cầu tổng quát và mục 13.3 được dẫn chiếu nhưng không có nội dung trong bản đọc được. Danh sách cần chốt bên dưới được tổng hợp từ các mục hiện có.

## 1. Chỉ dẫn cho AI triển khai

1. Đọc toàn bộ file trước khi làm một task. Kiểm tra repository, kiến trúc, quy ước, schema, tích hợp và test hiện có trước khi sửa code. Đặc tả không chỉ định stack.
2. Với mỗi task, xác định phạm vi, phụ thuộc, cấu hình cần duyệt và tiêu chí nghiệm thu. Dùng lại hệ thống hiện có nếu đáp ứng đặc tả.
3. Các giá trị ghi “BTC chốt”, “đề xuất” hoặc còn placeholder chỉ được dùng bằng fixture có đánh dấu trên staging. Không biến fixture thành cấu hình production.
4. Kiểm tra quyền, điều kiện, trạng thái và tổng tiền phía server. Giá do hệ thống tính, dựa trên cấu hình và snapshot lúc tạo đơn. Những thao tác thu tiền, phát hành quyền lợi, giữ/trả kho và đồng bộ check-in phải thử lại an toàn và xử lý được yêu cầu đồng thời.
5. Gặp quy tắc chưa chốt thì tiếp tục các phần độc lập. Ghi rõ câu hỏi, người quyết định và phần bị chặn. Báo cáo theo mã task, hành vi đã kiểm thử và lỗi còn mở.

## 2. Mục tiêu, phạm vi và vai trò

- Đại biểu hoàn tất đăng ký, thanh toán và nhận xác nhận trong dưới 10 phút trên desktop hoặc điện thoại, không cần email BTC. Đo mục tiêu trên luồng tự phục vụ có xác nhận tức thì. SWIFT có bước đối soát riêng.
- Phạm vi từ Register đến check-in, chứng từ sau hội nghị, quản trị và bàn giao. Bao gồm phòng JW Marriott Hotel Hanoi. Hệ nộp bài EasyChair/OpenReview và đặt khách sạn khác nằm ngoài phạm vi.
- Tiếng Anh mặc định, tiếng Việt, WCAG 2.1 AA. Hiển thị hạn AoE kèm giờ Hà Nội. Ví dụ 23:59 AoE ngày X tương ứng 18:59 Hà Nội ngày X+1. Tiền hiển thị rõ đơn vị và giai đoạn giá.
- Một tài khoản có thể lưu nháp và thay đổi đơn nhiều đợt. Sau thanh toán, giữ lịch sử, chỉ thu phần chênh lệch theo chính sách. Chứng từ được tải từ My Registration.
- HBG xây, vận hành, thu phí vào tài khoản HBG, đối soát, xuất hóa đơn, hỗ trợ trong 2 ngày làm việc, lo hậu cần và quyết toán. EAUT/BTC sở hữu dữ liệu, duyệt thiết kế, giá/hạn/R1–R6, chính sách và các ngoại lệ. IFAAMAS tham gia chốt giá/quy tắc theo tài liệu. Program Chairs phụ trách bài chưa phủ và quyết định rút bài/gia hạn.

## 3. Backlog triển khai

| Task | Phụ thuộc | Việc thực hiện | Xong khi |
|---|---|---|---|
| AAM-01 — Cấu hình sự kiện | Quyết định BTC | Tạo cấu hình hạng, gói, ngày, hạn AoE, bảng giá, tiền tệ, R1–R6, add-on, mã giảm giá, quỹ phòng và mẫu email | BTC duyệt được bộ cấu hình và đội web đổi cấu hình qua admin |
| AAM-02 — Trang Register và tài khoản | AAM-01 | Bước 0 với giá, countdown, quyền lợi, tư vấn gói 3 câu, FAQ, visa, hủy và hỗ trợ. Bước 1 email/OTP; Google hoặc ORCID là tùy chọn | Đăng nhập được trên desktop/mobile và hiển thị quy đổi hạn đúng |
| AAM-03 — Form và lưu nháp | AAM-01, 02 | Xây luồng bước 2–8, progress, điều kiện hiển thị, tổng tiền trực tiếp, bản xem trước badge và lưu nháp mỗi bước | Quay lại hoặc mở lại nháp còn dữ liệu, lựa chọn sai bị chặn |
| AAM-04 — Bài báo và độ phủ | AAM-01, 02, 03 | Import bài CSV, tra theo email/Paper ID, chọn presenter, tính Extra Paper, cập nhật độ phủ và nhắc tác giả | Chạy đúng R1–R6, bài nhập bổ sung xuất hiện, có danh sách chưa phủ |
| AAM-05 — Tính giá, giảm giá và tồn | AAM-01, 03, 04 | Báo giá, kiểm mã, giữ giá, giữ/trả tồn dinner và phòng theo cấu hình, tách các dòng tiền | Đơn lưu đúng giá và tồn không bị bán vượt khi tạo đơn đồng thời |
| AAM-06 — Đơn và thanh toán | AAM-05 | Tạo đơn, thẻ qua webhook, SWIFT, VietQR, đối soát, xử lý thiếu/thừa/quá hạn, thử lại | Xác nhận và phát hành quyền lợi một lần cho giao dịch hợp lệ |
| AAM-07 — Chứng từ và thư visa | AAM-03, 06 | Proforma, receipt, hóa đơn, thông tin phát hành và quy trình thư mời có QR xác thực | Chứng từ đúng điều kiện, công khai đúng trường xác thực |
| AAM-08 — Đăng ký nhóm | AAM-03, 04, 06 | Một người chọn vé cho N đại biểu, thanh toán một lần, một hóa đơn, gửi E9 | Đại biểu bổ sung hồ sơ riêng, người trả thấy trạng thái từng người |
| AAM-09 — My Registration và thay đổi | AAM-04, 05, 06, 07 | Sửa đăng ký, thêm bài/dịch vụ, hủy/hoàn, chuyển nhượng, ngoại lệ trình bày và tài liệu tự tải | Có phiên bản đơn, biên lai chênh lệch và kiểm tra bảo toàn độ phủ |
| AAM-10 — Email giao dịch | Các task phát sinh sự kiện | Mẫu song ngữ E1–E11, lịch gửi, domain SPF/DKIM/DMARC | Trigger đúng và mẫu chỉnh được trong admin |
| AAM-11 — Admin, phân quyền, báo cáo | AAM-01 trở đi | Thao tác vận hành, dashboard, nhật ký, xuất dữ liệu theo quyền, báo cáo BTC | HBG vận hành từ UI, BTC giám sát/duyệt bằng tài khoản riêng |
| AAM-12 — Badge, kiosk và check-in | AAM-06, 10, 11 | In thẻ theo lô, quét/tra người, ghi nhận theo ngày, đồng bộ offline, chứng nhận | Mất mạng 10 phút vẫn ghi nhận và đồng bộ đầy đủ |
| AAM-13 — Bảo mật, staging, mở cổng | Xuyên suốt | Kiểm quyền, lưu trữ, hiệu năng, tiếp cận, UAT, bàn giao và go-live | BTC duyệt, các điều kiện mở cổng được đáp ứng |

## 4. Pipeline và form

| Giai đoạn | Luồng và điều kiện hoàn thành |
|---|---|
| A — Tiếp cận | Bước 0–1. Register now/Register for a group. OTP 6 số hết hạn 10 phút, nhắc dùng email nộp bài/học bổng, khớp email tác giả. HBG nhập giá/hạn/import, BTC duyệt trước mở cổng. |
| B — Điền form | Bước 2–7. Tự lưu nháp, áp dụng R1–R6, tính tiền/tồn. Hiện tổng tiền cột phải trên desktop và thanh đáy trên mobile. Đơn chính thức được tạo khi đại biểu hoàn tất rà soát và chọn thanh toán. |
| C — Thanh toán | Bước 8 và đối soát. Tóm tắt từng dòng, hóa đơn, phương thức. Trang xác nhận có mã dạng AAMAS27-000123 và QR. Dùng trạng thái đã xác nhận làm mốc phát hành QR, receipt và thư sau thanh toán. |
| D — Sau đăng ký | Tự phục vụ, theo dõi chuyển khoản và bài chưa phủ, E10, khóa sửa, chốt ăn uống/phòng và in thẻ. HBG xử lý ngoại lệ theo quyền. |
| E — Tại và sau hội nghị | Check-in, phát thẻ, hỗ trợ tại quầy, chứng nhận và khảo sát. HBG báo cáo và bàn giao. |

| Bước | Trường và điều kiện |
|---|---|
| 2 — Hồ sơ | Email bắt buộc, khóa nhận diện tài khoản. Họ/tên Unicode đầy đủ, tên thẻ bắt buộc tối đa 30 ký tự có xem trước, cơ quan bắt buộc gợi ý ROR, quốc gia ISO 3166 bắt buộc, chức danh, điện thoại tùy chọn E.164, ORCID tùy chọn có xác thực định dạng và điền sẵn nếu đăng nhập ORCID. |
| 3 — Hạng | Hạng bắt buộc, Student/Retired hiện upload PDF/JPG/PNG ≤5 MB. Thanh toán ngay, minh chứng duyệt riêng, từ chối có lý do và link trả chênh lên Regular. Mã học bổng/giảm giá. |
| 4 — Bài | Hiện nếu khớp email tác giả hoặc chọn Tôi là tác giả. Danh sách bài, Paper ID tra cứu, chọn bài và người trình bày. Email lệch vào hàng chờ duyệt. |
| 5 — Gói | Gói/ngày W/T theo cấu hình. Chọn W/T dự kiến theo ngày. DC chỉ hiện với đại biểu đã được chọn, gắn vào Main. Chặn W/T Only khi đã chọn phủ main track. |
| 6 — Dịch vụ | JW Marriott, vé dinner thêm và tồn khả dụng, tour/đưa đón theo cấu hình duyệt, tên in vé và chế độ ăn từng người đi cùng. |
| 7 — Hậu cần | Ăn uống: không yêu cầu, chay, thuần chay, Halal, không gluten, dị ứng có mô tả. Nhu cầu tiếp cận và phòng cho con bú. Bật thư mời mới hiện thông tin visa. Consent bắt buộc: Code of Conduct, điều khoản/chính sách hủy, xử lý dữ liệu. Tùy chọn: công khai tên, chia sẻ email với nhà tài trợ, chụp ảnh, tình nguyện viên sinh viên. Lưu phiên bản và thời điểm đồng ý. |
| 8 — Hóa đơn | Tên người/đơn vị mua, địa chỉ, email hóa đơn, mã số thuế/VAT ID và PO nếu có. Sửa trước phát hành, sau đó gửi yêu cầu điều chỉnh. |

Đăng ký nhóm: người trả tiền nhập email, hạng và gói từng người. Mỗi đại biểu nhận E9 để tự bổ sung bước 2, 4, 7. Người trả tiền theo dõi tiến độ hoàn tất, quyền xem dữ liệu nhạy cảm tuân theo phân quyền.

## 5. Giá, gói, tồn phòng và giảm giá

- Giá cơ sở tra theo hạng × gói × giai đoạn. Cộng dịch vụ và Extra Paper, trừ mã giảm giá theo điều kiện. Early từ mở cổng tới hạn tác giả 23:59 AoE. Late đến mốc BTC chốt, khoảng 7 ngày trước hội nghị theo đề xuất. On-site dùng form web tại quầy trong hội nghị.
- Regular (Academic) và Industry đủ điều kiện phủ main track. Student/Retired theo R3. Local/LMIC là hạng đề xuất, cần BTC chốt điều kiện, minh chứng và quyền phủ. Keynote/BTC/tình nguyện viên/nhà tài trợ dùng mã mời, hạng khách mời được mô tả là không phủ main track.
- Main gồm 3 ngày, tài liệu, tea break, trưa, Welcome Reception. Regular/Industry kèm Conference Dinner. Main + 1/2 ngày W/T thêm ngày tương ứng. W/T Only 1/2 ngày gồm tea break và trưa các ngày W/T. DC miễn phí cho người được chọn kèm đăng ký Main.
- Mã học bổng giảm % hoặc miễn phí, mã tình nguyện viên/nhà tài trợ/khách mời có số suất. Lưu giá trị, hạng/gói, lượt, hạn và email nếu gắn. Báo rõ mã cấp cho email khác. Hỗ trợ tra theo email hoặc code theo đề xuất ở mục tham khảo.
- Vé dinner thêm dành cho người đi cùng hoặc sinh viên, hiển thị tồn và tự ẩn khi hết. Đưa đón Nội Bài theo dịch vụ được BTC đồng ý.

**Phòng JW Marriott**

- Deluxe Room và Deluxe Lake View Room. Một phòng mỗi đại biểu, đứng tên chính mình, không ở ghép/đặt hộ. Cấu hình giá mỗi đêm, bao gồm bữa sáng/thuế/phí hay chưa, ngày sớm nhất/muộn nhất, cutoff và số phòng mỗi loại mỗi đêm.
- Chọn check-in/check-out và yêu cầu riêng (giường, giờ đến, không hút thuốc). Kiểm tra tất cả đêm, từ ngày nhận đến trước ngày trả. Báo hết và gợi ý loại thay thế có đủ tồn. Ghi dòng riêng loại phòng, số đêm, khoảng ngày trên đơn, receipt và hóa đơn.
- Đơn chuyển khoản giữ phòng 10 ngày. Hết hạn trả toàn bộ đêm về quỹ. E3 và My Registration hiển thị chi tiết đặt phòng và mã xác nhận khách sạn khi HBG cập nhật sau rooming list. HBG gửi rooming list, thanh toán khách sạn theo hợp đồng. Chi phí ngoài gói do đại biểu trả tại khách sạn.
- Sau hạn đặt, ẩn mục bán phòng. Đổi loại/ngày đến cutoff nếu còn phòng, thu/hoàn chênh lệch. Hủy theo chính sách hợp đồng do BTC chốt.

## 6. Bài báo và quy tắc độ phủ

Import CSV từ Program Chairs gồm Paper ID, tiêu đề, track, loại bài (full, extended abstract, demo, blue sky, JAAMAS, workshop), email tác giả. Hỗ trợ thêm bài nhận muộn. Không đồng nhất trạng thái giữ chỗ tạm với đã phủ chính thức.

| Mã | Xử lý |
|---|---|
| R1 | Mặc định đề xuất bắt buộc phủ main full/extended, Demo, Blue Sky, JAAMAS. |
| R2 | Workshop không bắt buộc theo mặc định đề xuất. |
| R3 | BTC chọn A: mọi hạng theo phương án mô tả; hoặc B: chỉ Regular/Industry phủ main. Đối chiếu A với loại khách mời và trạng thái duyệt SV trước khi chốt tập hạng thực tế. |
| R4 | Mặc định 2 bài cho một đăng ký. Mỗi khoản Extra Paper mở thêm 2 suất theo ví dụ. Với N bài, số khoản mua thêm là max(0, ceil(N / 2) − 1) khi cấu hình giới hạn bằng 2. |
| R5 | Bài cần đăng ký hợp lệ trước hạn tác giả (Early 23:59 AoE). Cần xác nhận cách tính chính thức khi đơn chuyển khoản tạo trong Early nhưng tiền về sau hạn tác giả. |
| R6 | Chỉ tác giả có email khớp được tự gắn. Email lệch tra Paper ID và chuyển admin duyệt. |

- Bài do đồng tác giả phủ hiện nhãn kèm tên người đăng ký, không cần chọn lại. Với R3-B, Student chọn main track được gợi ý nâng Regular hoặc nhờ đồng tác giả. Ghi người trình bày từng bài.
- Nhắc tất cả tác giả của bài chưa phủ 14/7/3/1 ngày trước hạn, link điền sẵn Paper ID. Hết hạn gửi Program Chairs danh sách chưa phủ. Đề xuất trình bày trực tiếp. Khi ốm hoặc visa bị từ chối, cho gửi yêu cầu ngoại lệ có minh chứng và video nếu được duyệt. Bài vẫn phải có đăng ký hợp lệ.
- Chặn hủy hoặc hạ Student nếu thay đổi làm mất đăng ký đang phủ bài và chưa có đăng ký khác thay thế. Cần thống nhất phạm vi áp dụng khi R3-A cho phép Student.

| Trạng thái đăng ký | Tác động lên bài |
|---|---|
| Nháp | Không phủ. |
| Chờ thanh toán | Với chuyển khoản trong cửa sổ 10 ngày, hiển thị giữ chỗ tạm. |
| Đã xác nhận hoặc đã check-in | Phủ nếu đăng ký đáp ứng quy tắc của bài. Việc miễn phí không tự cấp quyền phủ cho hạng không hợp lệ. |
| Chờ duyệt minh chứng | Tài liệu mục 9 ghi không phủ. Cần xác nhận khi bật R3-A. Duyệt minh chứng là trạng thái nghiệp vụ riêng với trạng thái tiền. |
| Hết hạn, đã hủy, đã hoàn | Không phủ. Tính lại khi trạng thái thay đổi. |

## 7. Thanh toán, thay đổi và chứng từ

- Thẻ quốc tế Visa/Mastercard/JCB/Amex qua cổng được cấp phép tại Việt Nam theo yêu cầu đặc tả, 3-D Secure, lưu transaction ID. Webhook hợp lệ xác nhận. Khi chờ xử lý khóa nút bấm, idempotency theo đơn, thẻ thất bại thử lại hoặc đổi phương thức giữ dữ liệu.
- SWIFT dùng mã đăng ký trong nội dung, phí OUR, HBG đối soát thường 3–10 ngày. VietQR điền tiền/nội dung, đối soát API ngân hàng hoặc admin. USD quốc tế và VND nội địa là đề xuất.
- Đơn chuyển khoản khóa giá theo thời điểm tạo trong 10 ngày. Sau hạn cho tạo lại giá hiện hành từ dữ liệu cũ, thông báo hết hạn, trả tồn phòng và bỏ phủ tạm. HBG ghi số tiền thực nhận khi thiếu/thừa, hệ thống gửi link trả bù hoặc theo dõi công nợ hoàn.
- Proforma PDF trước khi trả tiền, có ngân hàng và mã đơn. Receipt PDF song ngữ khi thành công. Hóa đơn điện tử của HBG lưu file/link trong My Registration. Chứng nhận PDF có mã xác thực, dựa trên check-in, gửi theo E11.
- Mọi thay đổi tạo phiên bản mới, lưu biên lai cũ và ghi chênh lệch trên biên lai mới. Refund về phương thức gốc, thẻ xử lý qua API và chuyển khoản qua tài khoản đại biểu cung cấp trong form. Khóa tự sửa 23:59 AoE trước hội nghị 3 ngày, sau đó xử lý tại quầy.

| Thay đổi | Trước Early | Sau Early | Quyền |
|---|---|---|---|
| Nâng gói/thêm W/T/dinner | Trả chênh theo giá hiện hành | Tương tự | Tự phục vụ |
| Đổi W/T cùng ngày, thêm bài còn suất | Miễn phí | Miễn phí, vẫn xét hạn phủ bài | Tự phục vụ |
| Hạ gói | Hoàn chênh trừ phí | Không hoàn | Admin duyệt yêu cầu |
| Chuyển nhượng cùng hạng | Miễn phí | Miễn phí đến trước hội nghị 7 ngày | Admin duyệt yêu cầu |
| Hủy toàn bộ | Hoàn trừ phí | Không hoàn | Admin duyệt yêu cầu |
| Visa bị từ chối có minh chứng | Hoàn trừ phí | Hoàn trừ phí | Admin duyệt yêu cầu, ngoại lệ theo BTC |
| Đổi/hủy phòng | Theo mục phòng JW Marriott | Theo cutoff/chính sách khách sạn | Đổi tự phục vụ, hủy do HBG |

Mức phí xử lý chưa chốt. 6–8% là tham khảo trong tài liệu.

## 8. Thư mời visa

- Họ tên đúng hộ chiếu, ngày sinh, giới tính, quốc tịch, số hộ chiếu, hạn, ngày đến/đi, cửa khẩu mặc định Nội Bài. Kiểm tra hạn còn ít nhất 6 tháng sau ngày hội nghị và cảnh báo miễn thị thực theo cấu hình BTC.
- Sau xác nhận, tạo PDF song ngữ theo mẫu duyệt có chữ ký Local Chair/Hiệu trưởng EAUT và QR. Trang xác thực công khai chỉ hiện trạng thái hợp lệ, tên và ngày cấp. Thư có cơ quan, hội nghị/ngày/địa điểm, mã đăng ký, tên bài nếu có, thông tin hộ chiếu và tuyên bố tự chi trả.
- Yêu cầu thư trước thanh toán chuyển hàng chờ BTC/admin duyệt theo quyền. Ưu tiên tác giả bài đã nhận. Chốt cơ chế chữ ký trước phát hành.
- Hướng dẫn theo tài liệu nguồn: dẫn [cổng e-visa chính thức](https://evisa.xuatnhapcanh.gov.vn), gợi ý nộp ít nhất 30 ngày trước chuyến đi và khai mục đích tham dự hội nghị. Nội dung visa công khai cần BTC duyệt trước khi đăng.

## 9. Email giao dịch

| Mã | Trigger | Nội dung |
|---|---|---|
| E1 | Đăng nhập | OTP 6 số, 10 phút |
| E2 | Chọn chuyển khoản | Proforma, ngân hàng, VietQR nếu áp dụng, hạn 10 ngày |
| E3 | Xác nhận | Mã đăng ký, QR, gói, bài phủ, receipt, My Registration, .ics và phòng nếu có |
| E4 | Sau E3 nếu yêu cầu thư | PDF và hướng dẫn e-visa |
| E5 | Ngày 5 và 9 khi đang chờ tiền | Số tiền, hạn |
| E6 | 14/7/3/1 ngày trước hạn tác giả | Bài chưa phủ, link Paper ID điền sẵn |
| E7 | Duyệt/từ chối minh chứng | Kết quả, lý do và link trả chênh nếu từ chối |
| E8 | Thay đổi, hủy, hoàn | Phiên bản đơn, số tiền |
| E9 | Đăng ký nhóm | Link tự bổ sung bài, ăn uống, visa |
| E10 | 7 ngày trước hội nghị | QR, bản đồ, đi lại Nội Bài, lịch, wifi, app chương trình |
| E11 | 1 ngày sau hội nghị | Cảm ơn, chứng nhận đủ điều kiện, khảo sát |

## 10. Admin, check-in và dữ liệu

| Vai trò | Quyền chính |
|---|---|
| HBG Super admin | Cấu hình sau BTC duyệt và phân quyền |
| HBG Tài chính | Đơn, thanh toán, đối soát, hoàn, hóa đơn, báo cáo |
| HBG Đăng ký & hỗ trợ | Hồ sơ trừ hộ chiếu, duyệt minh chứng, chuyển nhượng, tạo mã và gửi lại email |
| HBG Visa | Hộ chiếu, soạn thư, xuất danh sách đại biểu nước ngoài |
| BTC giám sát | Dashboard/báo cáo/audit, duyệt ngoại lệ và mã học bổng, không xem hộ chiếu |
| Local Chair/Hiệu trưởng | Thư chờ ký, chữ ký theo cơ chế được duyệt |
| Program Chairs | Import bài, theo dõi độ phủ, xử lý ngoại lệ trình bày theo phân công chốt |
| HBG Hậu cần / BTC xem | Suất theo ngày, ăn uống, tiếp cận, xuất file, in badge |
| Tình nguyện viên | Tên, gói, trạng thái, quét QR/đánh dấu check-in |

- 2FA cho admin, audit ai/lúc nào/trước-sau cho mọi thao tác admin. Mã hóa hộ chiếu khi lưu. Minh chứng ở kho riêng, xóa 6 tháng sau hội nghị. Giới hạn dữ liệu theo vai trò ở cả UI, API và export. Cần phương án cụ thể cho đỉnh tải 48 giờ trước Early và duyệt điều khoản, pháp lý, lưu trữ theo yêu cầu Việt Nam/GDPR nêu ở nguồn.
- Dashboard thời gian thực: đăng ký theo trạng thái/hạng/gói/quốc gia, biểu đồ tích lũy so mục tiêu, thu/chờ/hoàn theo phương thức và tiền tệ, độ phủ và danh sách bài chưa phủ, hàng chờ minh chứng/đối soát/hoàn-hủy/visa/ngoại lệ, hậu cần theo ngày/W/T/dinner/ăn uống. Theo dõi đặt phòng theo loại và từng đêm để phục vụ báo cáo.
- Export CSV/XLSX theo quyền cho đại biểu, đối soát, hóa đơn, thẻ, ăn uống, visa, check-in từng ngày, báo cáo IFAAMAS. HBG báo cáo tuần từ mở tới đóng, gồm tài chính, bài chưa phủ, thư cấp, hàng chờ/ngoại lệ, sự cố và phòng bán so với quỹ. Đóng cổng và sau hội nghị tổng kết, quyết toán, bàn giao CSV/XLSX và xóa bản lưu theo thỏa thuận.
- Badge PDF đúng khổ hoặc CSV, in lô theo họ A–Z. Tên trên thẻ, cơ quan, quốc gia, QR chỉ chứa mã đăng ký, màu Delegate/Student/Speaker/Organizer/Volunteer/Sponsor/Press. Mặt sau có ký hiệu dinner, ngày W/T, chế độ ăn.
- Quầy/kiosk quét QR E3/E10/My Registration, hiển thị tên, gói, quyền lợi và cảnh báo. Tra tên/email nếu thiếu QR. Quầy riêng cho in lại, sự cố và tại chỗ. Ghi theo từng ngày/quyền lợi main, W/T, dinner. Offline lưu sự kiện, đồng bộ lại và tránh ghi trùng. Tình nguyện viên do BTC cử và HBG cấp quyền.

## 11. Nghiệm thu và lịch

| Test | Kỳ vọng |
|---|---|
| UAT-01 Regular Main Early bằng thẻ | E3, QR, receipt |
| UAT-02 Tác giả 3 bài | Thêm 1 Extra Paper và cập nhật đúng cả 3 bài |
| UAT-03 Hai đồng tác giả | Người sau thấy tên người đã phủ |
| UAT-04 Student chọn bài main | R3-B chặn và gợi ý nâng. Kiểm tra thêm R3-A theo cấu hình được duyệt |
| UAT-05 Chuyển khoản cuối Early, tiền ngày 8 | Giữ giá Early |
| UAT-06 Chuyển khoản quá ngày 10 | Hết hạn, dữ liệu còn, tạo lại được |
| UAT-07 Thanh toán thẻ lỗi rồi thử lại | Không trừ hai lần |
| UAT-08 Nâng Main lên Main + 2 W/T sau Early | Chỉ thu chênh theo giá Late |
| UAT-09 Hủy đăng ký duy nhất phủ bài | Bị chặn với lý do |
| UAT-10 Nhóm 5 người | 1 hóa đơn, 5 E9, tự bổ sung hồ sơ |
| UAT-11 Visa | Hộ chiếu sát hạn cảnh báo, hồ sơ hợp lệ nhận E4, QR xác thực hoạt động |
| UAT-12 Check-in offline 10 phút | Ghi nhận đầy đủ và đồng bộ |
| UAT-13 Lake View hết đêm | Gợi ý Deluxe nếu còn, chuyển khoản hết hạn trả phòng |

Test thêm iPhone Safari, Android Chrome, desktop, tên dấu và CJK, Gmail/Outlook. UAT theo nguồn dùng staging, tiền thật giá trị nhỏ và hoàn sau test, có BTC chốt quyết định. HBG/BTC thống nhất phạm vi giao dịch test trước khi thực hiện.

| Mốc (M = mở cổng) | Việc | Chủ trì |
|---|---|---|
| M−10 tuần | Chốt quyết định và ký hợp đồng cổng thanh toán | BTC, HBG |
| M−8 tuần | Wireframe 8 bước và admin, trình BTC duyệt | Đội web |
| M−4 tuần | Staging A–C và E1–E4 | Đội web |
| M−2 tuần | 13 UAT, sửa lỗi, pháp chế duyệt điều khoản | Đội web, QLDA |
| M−1 tuần | Import bài, nhập giá thật, mở thử cho 10 người trong BTC | QLDA, Program Chairs |
| M | Mở cổng, thông báo website và email tác giả | QLDA |
| M+4 tuần | Hoàn thiện D–E, in thẻ, check-in, chứng nhận | Đội web |

Lịch nguồn đặt UAT của một số tính năng D–E trước M nhưng hoàn thiện D–E sau M. Xác nhận với QLDA phiên bản cần có cho nghiệm thu trước mở cổng và tiêu chí chuyển giao sau M.

## 12. Các quyết định cần chốt

| Chủ trì | Nội dung chờ quyết định |
|---|---|
| BTC, IFAAMAS | Hạng, gói, bảng giá, Extras, giới hạn dinner, Local/LMIC, giá và hạn Early/Late/On-site, ngày hội nghị/mở cổng; gói tour và dịch vụ được mở. |
| BTC, Program Chairs, IFAAMAS | R1–R6 và phương án A/B; quyền của khách mời/Local/LMIC; ảnh hưởng minh chứng chưa duyệt với R3-A; chuyển khoản còn hạn nhưng qua hạn tác giả; quyền duyệt ngoại lệ trình bày (mục 5.5 ghi Local Chairs, mục 11.1 ghi Program Chairs); lịch và quy tắc gia hạn. |
| HBG, BTC, tài chính | Ngân hàng/cổng, USD trực tiếp hay quy đổi VND, phí ai chịu, hóa đơn VAT và thuế suất, lịch quyết toán, trách nhiệm hoàn sau quyết toán; cách tính chênh cho nâng gói từ đơn ở kỳ giá cũ. |
| BTC, HBG, khách sạn | Giá/phần bao gồm, quỹ theo đêm, khoảng ngày bán, hạn đặt, điều kiện hủy, lịch gửi rooming list. |
| BTC, HBG | Phí xử lý và quyền duyệt ngoại lệ hủy/hoàn, điều kiện chuyển nhượng, các giới hạn cho My Registration và vận hành sau cutoff. |
| BTC, Local Chair, EAUT | Mẫu visa, chữ ký có sẵn hay hàng chờ ký, duyệt thư trước thanh toán, danh sách miễn thị thực, nội dung công khai và tiêu chí cấp lại. |
| BTC, QLDA, pháp chế và kỹ thuật | Nội dung chính thức mục 13.3, chi tiết kỹ thuật mục 12, chỉ tiêu tải, lưu giữ dữ liệu ngoài minh chứng SV, bàn giao/xóa, điều kiện phát hành chứng nhận, phạm vi D–E trước M. |

### Tài liệu tham khảo được dẫn trong đặc tả

- [AAMAS 2026](https://cyprusconferences.org/aamas2026/registration/) — tham khảo hạng Industry/Student-Retired, Change Order và phương án giới hạn hạng phủ.
- [AAMAS 2024](https://www.aamas2024-conference.auckland.ac.nz/registration/) — tham khảo ba kỳ giá, DC, vé dinner người đi cùng và chính sách hủy. AAMAS 2027 đề xuất tự đổi W/T cùng ngày và nâng gói theo chênh lệch.
- [AAMAS 2023](https://aamas2023.soton.ac.uk/registration/registration-instructions/) — tham khảo mã học bổng theo email, workshop không bắt buộc phủ và ngoại lệ trình bày bằng video.

