<?php

return [
    3 => ['Category', 'Hạng đại biểu', [
        'category' => ['Delegate category', 'Hạng đại biểu', 'select', ['Regular','Industry','Student/Retired','Local / LMIC','Invited/Scholarship'], 'required'],
        'discount_code' => ['Scholarship or discount code', 'Mã học bổng hoặc giảm giá', 'text'],
    ]],
    4 => ['Papers', 'Bài báo', [
        'paper_ids' => ['Paper IDs for verification (one per line)', 'Mã bài cần xác minh (mỗi mã một dòng)', 'textarea'],
        'presenters' => ['Presenter for each paper', 'Người trình bày từng bài', 'textarea'],
    ]],
    5 => ['Attendance', 'Gói tham dự', [
        'package' => ['Attendance package', 'Gói tham dự', 'select', ['Main','Main + 1 W/T Day','Main + 2 W/T Days','W/T Only','Main + W/T'], 'required'],
        'day_1' => ['Day 1 workshop or tutorial', 'Workshop hoặc tutorial ngày 1', 'text'],
        'day_2' => ['Day 2 workshop or tutorial', 'Workshop hoặc tutorial ngày 2', 'text'],
    ]],
    6 => ['Additional services', 'Dịch vụ bổ sung', [
        'guest_dinners' => ['Additional dinner tickets requested', 'Số vé tiệc muốn mua thêm', 'number'],
        'companions' => ['Guest names and dietary needs', 'Tên và chế độ ăn của người đi cùng', 'textarea'],
        'transfer' => ['Request airport transfer', 'Yêu cầu đưa đón sân bay', 'checkbox'],
        'transfer_direction' => ['Transfer direction','Chiều đưa đón','select',['Arrival','Departure','Arrival and departure']],
        'transfer_type' => ['Transfer type','Loại dịch vụ đưa đón','select',config('aamas.transfer_types',[])],
        'hotel' => ['Request a room at JW Marriott', 'Yêu cầu phòng tại JW Marriott', 'checkbox'],
        'room' => ['Room type', 'Loại phòng', 'select', ['Deluxe','Deluxe Lake View']],
        'arrival' => ['Check-in date', 'Ngày nhận phòng', 'date'],
        'departure' => ['Check-out date', 'Ngày trả phòng', 'date'],
        'room_notes' => ['Room preferences', 'Yêu cầu riêng về phòng', 'text'],
    ]],
    7 => ['Logistics and consent', 'Hậu cần và cam kết', [
        'diet' => ['Dietary requirements', 'Chế độ ăn', 'select', ['None','Vegetarian','Vegan','Halal','Gluten-free','Allergy']],
        'allergies' => ['Allergy details', 'Chi tiết dị ứng', 'text'],
        'access' => ['Accessibility or nursing room needs', 'Nhu cầu tiếp cận hoặc phòng cho con bú', 'textarea'],
        'visa' => ['Request a visa invitation', 'Yêu cầu thư mời visa', 'checkbox'],
        'passport_name' => ['Full name on passport', 'Họ tên trên hộ chiếu', 'text'],
        'passport' => ['Passport number', 'Số hộ chiếu', 'text'],
        'expiry' => ['Passport expiry', 'Ngày hết hạn hộ chiếu', 'date'],
        'policies' => ['I agree to the Code of Conduct, Terms & Cancellation Policy, and data processing notice.','Tôi đồng ý với quy tắc ứng xử, điều khoản và thông báo xử lý dữ liệu.','checkbox'],
        'updates' => ['I agree to receive optional conference updates and announcements.','Tôi đồng ý nhận tin hội nghị.','checkbox'],
    ]],
    8 => ['Review and billing', 'Rà soát và hóa đơn', [
        'buyer' => ['Buyer or institution', 'Người mua hoặc đơn vị', 'text','', 'required'],
        'address' => ['Billing address', 'Địa chỉ hóa đơn', 'textarea','', 'required'],
        'tax_id' => ['Tax or VAT ID', 'Mã số thuế', 'text'],
        'billing_email' => ['Invoice email', 'Email nhận hóa đơn', 'email','', 'required'],
        'payment_method' => ['Preferred payment method','Phương thức thanh toán','select',['International card','International bank transfer','Domestic bank transfer']],
    ]],
];
