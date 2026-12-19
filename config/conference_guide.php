<?php

return [
    'register' => [
        'label' => ['en' => 'Registration Information', 'vi' => 'Thông tin đăng ký'],
        'sections' => [
            'categories' => [
                'en' => ['Registration Categories', 'Regular covers academics and researchers. Industry is for delegates working in companies. The Student/Retired category requires supporting documentation. Invitations and scholarships use a code.'],
                'vi' => ['Hạng đại biểu', 'Regular dành cho giảng viên và nhà nghiên cứu. Industry dành cho đại biểu doanh nghiệp. Hạng Student/Retired cần minh chứng. Khách mời và người nhận học bổng sử dụng mã được cấp.'],
            ],
            'groups' => [
                'view' => 'registration.group-link',
                'en' => ['Group Registration', 'Group registration lets one payer select packages for several delegates and receive a single invoice. Each delegate completes their own paper, dietary and visa information.'],
                'vi' => ['Đăng ký nhóm', 'Theo quy trình đăng ký nhóm, một người chọn gói cho nhiều đại biểu và nhận một hóa đơn chung. Mỗi đại biểu tự bổ sung bài báo, chế độ ăn và thông tin visa.'],
            ],
            'changes' => [
                'view' => 'registration.change-policy',
                'en' => ['Changes and Refunds', 'The proposed policy allows delegates to upgrade by paying the difference and switch workshops on the same day free of charge. Refund terms await approval.'],
                'vi' => ['Thay đổi và hoàn tiền', 'Theo chính sách đề xuất, đại biểu có thể nâng gói bằng cách trả phần chênh lệch và đổi workshop cùng ngày miễn phí. Điều kiện hoàn tiền đang chờ ban tổ chức phê duyệt.'],
            ],
        ],
    ],
    'authors' => [
        'label' => ['en' => 'Author Registration', 'vi' => 'Đăng ký tác giả'],
        'sections' => [
            'papers' => [
                'en' => ['Author Registration', 'Sign in with your submission email. One registration covers up to two papers. Covering three or four requires one Extra Paper Registration. A main-track paper requires a main conference package.'],
                'vi' => ['Giữ chỗ cho bài', 'Đăng nhập bằng email đã nộp bài. Một đăng ký giữ chỗ tối đa hai bài. Với ba hoặc bốn bài, cần mua thêm một Extra Paper Registration. Bài main track cần gói có hội nghị chính.'],
            ],
            'paper-id' => [
                'en' => ['Paper ID and co-authors', 'Use the Paper ID from your acceptance notice. If a co-author has already covered the paper, confirm who will present it. Paper lookup will open after the accepted list is imported.'],
                'vi' => ['Paper ID và đồng tác giả', 'Dùng Paper ID trong thông báo nhận bài. Nếu đồng tác giả đã đăng ký giữ chỗ, hãy thống nhất người trình bày. Chức năng tra cứu sẽ mở sau khi danh sách bài được nhập.'],
            ],
            'deadline' => [
                'en' => ['Author deadline', 'The author deadline is expected to coincide with the end of Early registration at 23:59 AoE. The organizers will publish the confirmed date on the registration fees page.'],
                'vi' => ['Hạn đăng ký tác giả', 'Hạn đăng ký tác giả dự kiến trùng hạn đăng ký sớm, lúc 23:59 AoE. Ban tổ chức sẽ công bố ngày chính thức trên trang gói và phí tham dự.'],
            ],
            'presenters' => [
                'en' => ['Presentation Guidelines', 'Identify the presenter for each paper. In case of illness or visa refusal, the proposed procedure allows an exception request with evidence for the Local Chairs to review.'],
                'vi' => ['Người trình bày và ngoại lệ', 'Tác giả chọn người trình bày cho từng bài. Theo quy trình đề xuất, nếu bị ốm hoặc bị từ chối visa, tác giả có thể gửi minh chứng để Local Chairs xét ngoại lệ trình bày.'],
            ],
        ],
    ],
    'travel' => [
        'label' => ['en' => 'Visa & Travel', 'vi' => 'Visa và đi lại'],
        'sections' => [
            'hotel' => [
                'view' => 'registration.hotel-details',
                'en' => ['JW Marriott Hanoi', 'The booking plan offers Deluxe and Deluxe Lake View rooms. Each delegate may reserve one room in their own name. Availability is checked for each night. Rates, dates and cancellation terms await confirmation.'],
                'vi' => ['JW Marriott Hà Nội', 'Có hai loại phòng dự kiến là Deluxe và Deluxe Lake View. Mỗi đại biểu được đặt một phòng đứng tên mình. Quỹ phòng tính theo từng đêm. Giá, ngày mở bán và điều kiện hủy đang chờ xác nhận.'],
            ],
            'visa' => [
                'en' => ['Visa Invitation Letter', 'Delegates who need a letter will provide passport details and planned travel dates. Letters are planned after payment. Requests before payment require approval.'],
                'vi' => ['Thư mời visa', 'Đại biểu cần thư mời sẽ khai thông tin hộ chiếu và ngày đến, ngày đi dự kiến. Theo quy trình, thư được cấp sau thanh toán. Yêu cầu cấp thư trước thanh toán cần được duyệt.'],
            ],
            'services' => [
                'en' => ['Meals and Transportation', 'Planned extras include airport transfers and additional dinner tickets. Delegates can specify dietary, allergy and accessibility needs during registration.'],
                'vi' => ['Ăn uống và đưa đón', 'Dịch vụ dự kiến có đưa đón từ sân bay Nội Bài và vé tiệc tối mua thêm. Đại biểu có thể khai chế độ ăn, dị ứng và nhu cầu hỗ trợ tiếp cận khi đăng ký.'],
            ],
        ],
    ],
    'help' => [
        'label' => ['en' => 'Help & FAQ', 'vi' => 'Trợ giúp và FAQ'],
        'sections' => [
            'otp' => [
                'en' => ['OTP sign-in', 'Use the most recent six-digit code within ten minutes. Check your email address and spam folder before requesting another code.'],
                'vi' => ['Trợ giúp đăng nhập OTP', 'Dùng mã 6 số mới nhất trong 10 phút. Kiểm tra địa chỉ email và thư rác trước khi yêu cầu gửi lại.'],
            ],
            'student' => [
                'en' => ['Student documentation', 'Prepare a valid student card or a letter from your department in PDF, JPG or PNG format, up to 5 MB.'],
                'vi' => ['Minh chứng sinh viên', 'Chuẩn bị thẻ sinh viên còn hạn hoặc thư xác nhận của khoa ở định dạng PDF, JPG hoặc PNG, tối đa 5 MB.'],
            ],
            'support' => [
                'en' => ['Contact support', 'HBG handles delegate enquiries and aims to respond within two working days. The support email will be published once confirmed.'],
                'vi' => ['Liên hệ hỗ trợ', 'HBG tiếp nhận yêu cầu của đại biểu và dự kiến phản hồi trong hai ngày làm việc. Địa chỉ email hỗ trợ sẽ được công bố khi có xác nhận.'],
            ],
            'methods' => [
                'en' => ['Payment Methods', 'The specification includes international cards, SWIFT and domestic VietQR transfers. A transfer order holds its price for ten days. Approved fees and payment details will appear when registration opens.'],
                'vi' => ['Phương thức và thời hạn', 'Các phương thức dự kiến gồm thẻ quốc tế, chuyển khoản SWIFT và VietQR nội địa. Đơn chuyển khoản giữ giá trong 10 ngày. Biểu phí đã duyệt và hướng dẫn thanh toán sẽ được công bố khi mở đăng ký.'],
            ],
            'documents' => [
                'en' => ['Receipts and Invoices', 'A proforma invoice is intended for funding approval before payment. After payment, delegates will receive a receipt. HBG handles electronic invoices. Prepare the billing name, address, email and tax ID if applicable.'],
                'vi' => ['Biên lai và hóa đơn', 'Proforma dùng để xin tạm ứng trước khi trả tiền. Sau thanh toán, đại biểu nhận biên lai. HBG phụ trách hóa đơn điện tử. Vui lòng chuẩn bị tên, địa chỉ, email nhận hóa đơn và mã số thuế nếu có.'],
            ],
        ],
    ],
    'on-site' => [
        'label' => ['en' => 'On-site Check-in', 'vi' => 'Đón tiếp đại biểu'],
        'sections' => [
            'badge' => [
                'en' => ['Badge Collection', 'The planned confirmation email includes your registration code and QR. At the desk, show the QR to collect your badge. Staff can also look up your name or email.'],
                'vi' => ['Thẻ và mã QR', 'Theo quy trình, email xác nhận sẽ có mã đăng ký và QR. Tại quầy, xuất trình QR để nhận thẻ. Nhân viên cũng có thể tra cứu theo tên hoặc email.'],
            ],
            'certificate' => [
                'en' => ['Certificate of Attendance', 'Attendance is recorded by day. Delegates who check in will be eligible to download an attendance certificate after the conference.'],
                'vi' => ['Chứng nhận tham dự', 'Việc tham dự được ghi nhận theo ngày. Đại biểu đã check-in sẽ có thể tải chứng nhận tham dự sau hội nghị.'],
            ],
        ],
    ],
];
