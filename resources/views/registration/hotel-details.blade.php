@php($vi = app()->getLocale() === 'vi')
<figure class="mb-6">
    <img class="block h-auto w-full rounded-lg" width="1280" height="720"
        src="https://marriott.scene7.com/is/image/marriotts7prod/jw-hanjw-jw-marriott-tvc-thumbnail-42684:Wide-Hor?fit=constrain&amp;wid=1280"
        alt="{{ $vi ? 'Toàn cảnh khách sạn JW Marriott Hà Nội' : 'Panoramic view of JW Marriott Hotel Hanoi' }}">
    <figcaption class="mt-2 text-sm text-gray-600">
        <a class="underline" href="https://www.marriott.com/en-us/hotels/hanjw-jw-marriott-hotel-hanoi/photos/">{{ $vi ? 'Ảnh của JW Marriott Hà Nội' : 'Photo courtesy of JW Marriott Hotel Hanoi' }}</a>
    </figcaption>
</figure>
<p class="mb-6 leading-relaxed text-gray-700">
    {{ $vi ? 'JW Marriott Hà Nội nằm bên hồ trên đường Đỗ Đức Dục. Khách lưu trú có thể dùng bữa tại khách sạn, bơi ở hồ bơi trong nhà hoặc sử dụng phòng tập và spa.' : 'JW Marriott Hotel Hanoi is a lakeside hotel on Do Duc Duc Road. Dining, an indoor pool, a fitness centre and a spa are available on site.' }}
</p>
<dl class="mb-6 grid gap-4 rounded-lg bg-gray-50 p-6 sm:grid-cols-2">
    <div>
        <dt class="font-semibold">{{ $vi ? 'Địa chỉ' : 'Address' }}</dt>
        <dd>{{ $vi ? 'Số 8 đường Đỗ Đức Dục, phường Từ Liêm, Hà Nội' : '8 Do Duc Duc Road, Tu Liem Ward, Hanoi' }}</dd>
    </div>
    <div>
        <dt class="font-semibold">{{ $vi ? 'Điện thoại khách sạn' : 'Hotel telephone' }}</dt>
        <dd><a class="text-primary underline" href="tel:+842438335588">+84 24 3833 5588</a></dd>
    </div>
    <div>
        <dt class="font-semibold">{{ $vi ? 'Nhận phòng' : 'Check-in' }}</dt>
        <dd>{{ $vi ? 'Từ 15:00' : 'From 3:00 pm' }}</dd>
    </div>
    <div>
        <dt class="font-semibold">{{ $vi ? 'Trả phòng' : 'Check-out' }}</dt>
        <dd>{{ $vi ? 'Trước hoặc lúc 12:00 trưa' : 'By noon' }}</dd>
    </div>
</dl>
<section class="mb-8">
    <h2 class="mb-3 text-2xl font-bold">{{ $vi ? 'Bản đồ khách sạn' : 'Hotel map' }}</h2>
    <iframe class="block w-full rounded-lg border border-gray-200" height="360" loading="lazy"
        title="{{ $vi ? 'Vị trí JW Marriott Hà Nội trên Google Maps' : 'JW Marriott Hotel Hanoi on Google Maps' }}"
        src="https://maps.google.com/maps?q=21.0079100,105.7831600&amp;z=16&amp;hl={{ $vi ? 'vi' : 'en' }}&amp;output=embed"
        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    <a class="mt-3 inline-block font-semibold text-primary underline"
        href="https://www.google.com/maps/dir/?api=1&amp;destination=21.0079100%2C105.7831600">{{ $vi ? 'Chỉ đường đến khách sạn trên Google Maps' : 'Get directions to the hotel on Google Maps' }}</a>
</section>
<h2 class="mb-2 text-2xl font-bold">{{ $vi ? 'Từ sân bay Nội Bài' : 'From Noi Bai International Airport' }}</h2>
<p class="leading-relaxed text-gray-700">{{ $vi ? 'Sân bay Nội Bài (HAN) cách khách sạn khoảng 28,8 km. Khách sạn có dịch vụ đưa đón tính phí và yêu cầu đặt trước. Bạn có thể gọi số khách sạn để hỏi giá cho chuyến bay của mình.' : 'The hotel is approximately 28.8 km from Noi Bai International Airport (HAN). Its paid airport transfer requires an advance reservation. Call the hotel for a quote for your arrival.' }}</p>
<p class="mt-3"><a class="text-primary underline" href="https://www.marriott.com/en-us/hotels/hanjw-jw-marriott-hotel-hanoi/overview/">{{ $vi ? 'Xem vị trí và thông tin dịch vụ trên Marriott' : 'View location and services on Marriott' }}</a></p>
<h2 class="mb-2 mt-8 text-2xl font-bold">{{ $vi ? 'Đặt phòng dành cho đại biểu AAMAS 2027' : 'AAMAS 2027 delegate bookings' }}</h2>
