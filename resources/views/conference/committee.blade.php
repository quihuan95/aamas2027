@extends('layouts.app')

@section('title', 'Committee - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold text-gray-900 mb-4 text-center">Committee</h1>
      <p class="text-lg text-gray-600 text-center mb-12 max-w-3xl mx-auto">
        Meet the distinguished members of our organizing committee who are making this conference possible.
      </p>

      <!-- Honorary Chairs -->
      <div class="mb-16">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-2 border-b-2 border-primary">Honorary Chairs</h2>
        <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/1. Đinh Văn Thành.jpg') }}" alt="Dinh Van Thanh"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Dinh Van Thanh</h3>
              <p class="text-sm text-gray-600">East Asia University of Technology (Vietnam)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/UK - Annalu Waller.jpg') }}" alt="Annalu Waller"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Annalu Waller</h3>
              <p class="text-sm text-gray-600">University of Salford, Manchester (UK)</p>
            </div>
          </div>
        </div>
      </div>

      <!-- General Chairs -->
      <div class="mb-16">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-2 border-b-2 border-primary">General Chairs</h2>
        <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/UK - Prof. Mo Saraee.jpg') }}" alt="Mo Saraee"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Mo Saraee</h3>
              <p class="text-sm text-gray-600">University of Salford, Manchester (UK)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/1. Đinh Văn Thành.jpg') }}" alt="Dinh Van Thanh"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Dinh Van Thanh</h3>
              <p class="text-sm text-gray-600">East Asia University of Technology (Vietnam)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/India - Umapada Pal.jpg') }}" alt="Umapada Pal"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Umapada Pal</h3>
              <p class="text-sm text-gray-600">Indian Statistical Institute (India)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/Australia - Prof. Michael Blumenstein.jpg') }}"
              alt="Michael Blumenstein" class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Michael Blumenstein</h3>
              <p class="text-sm text-gray-600">University of Technology Sydney, UTS (Australia)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/Bangladesh - Rajeh Palit.jpg') }}" alt="Rajesh Palit"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Rajesh Palit</h3>
              <p class="text-sm text-gray-600">North South University (Bangladesh)</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Program Chairs -->
      <div class="mb-16">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-2 border-b-2 border-primary">Program Chairs</h2>
        <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/UK - Shivakumara Palaiahnakote.jpeg') }}"
              alt="Shivakumara Palaiahnakote" class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Shivakumara Palaiahnakote</h3>
              <p class="text-sm text-gray-600">University of Salford, Manchester (UK)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/2. Nguyễn Nam Hoàng.jpg') }}" alt="Nguyen Nam Hoang"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Nguyen Nam Hoang</h3>
              <p class="text-sm text-gray-600">East Asia University of Technology (Vietnam)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/UK - Angelo Cangelosi_University of Manchester.jpg') }}"
              alt="Angelo Cangelosi" class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Angelo Cangelosi</h3>
              <p class="text-sm text-gray-600">University of Salford, Manchester (UK)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/USA - Dr. Pradeep K. Atrey.jpg') }}" alt="Pradeep K. Atrey"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Pradeep K. Atrey</h3>
              <p class="text-sm text-gray-600">University at Albany, State University of New York (USA)</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Workshop Chairs -->
      <div class="mb-16">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-2 border-b-2 border-primary">Workshop Chairs</h2>
        <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/UK - azaded mohammadi.jpg') }}" alt="Azadeh Mohammadi"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Azadeh Mohammadi</h3>
              <p class="text-sm text-gray-600">University of Salford, Manchester (UK)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/UK - Taha Mansouri.jpeg') }}" alt="Taha Mansouri"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Taha Mansouri</h3>
              <p class="text-sm text-gray-600">University of Salford, Manchester (UK)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/China - Tong Lu.jpeg') }}" alt="Tong Lu"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Tong Lu</h3>
              <p class="text-sm text-gray-600">Nanjing University (China)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/Bangladesh - Mohammad Rashedur Rahman.jpg') }}"
              alt="Mohammad Rashedur Rahman" class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Mohammad Rashedur Rahman</h3>
              <p class="text-sm text-gray-600">University of Salford, Manchester (UK)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/4. Lê Trung Thực.jpg') }}" alt="Le Trung Thuc"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Le Trung Thuc</h3>
              <p class="text-sm text-gray-600">East Asia University of Technology (Vietnam)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/3. Lê Đức Huy.jpg') }}" alt="Le Duc Huy"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Le Duc Huy</h3>
              <p class="text-sm text-gray-600">East Asia University of Technology (Vietnam)</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Award Chairs -->
      <div class="mb-16">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-2 border-b-2 border-primary">Award Chairs</h2>
        <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/UK - Haomin Yu.jpg') }}" alt="Haomin Yu"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Haomin Yu</h3>
              <p class="text-sm text-gray-600">University of Salford, Manchester (UK)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/UK - Georgios A Dafolulas.jpg') }}" alt="Georgios A. Dafoulas"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Georgios A. Dafoulas</h3>
              <p class="text-sm text-gray-600">Middlesex University (UK)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/Iran - Behrouz Shahgholi.jpg') }}" alt="Behrouz Shahgholi"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Behrouz Shahgholi</h3>
              <p class="text-sm text-gray-600">University of Isfahan, Isfahan (Iran)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/Bangladesh - Kaushik Deb.jpg') }}" alt="Kaushik Deb"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Kaushik Deb</h3>
              <p class="text-sm text-gray-600">Chittagong University of Engineering and Technology (Bangladesh)</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Finance Chairs -->
      <div class="mb-16">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-2 border-b-2 border-primary">Finance Chairs</h2>
        <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/UK - Maybin Muyeba.jpeg') }}" alt="Maybin Muyeba"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Maybin Muyeba</h3>
              <p class="text-sm text-gray-600">University of Salford, Manchester (UK)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/UK - Nathan Topping.jpg') }}" alt="Nathan Topping"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Nathan Topping</h3>
              <p class="text-sm text-gray-600">University of Salford, Manchester (UK)</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Publication Chairs -->
      <div class="mb-16">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-2 border-b-2 border-primary">Publication Chairs</h2>
        <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/7. Nguyen Thi Thanh Nhan.jpg') }}" alt="Nguyen Thi Thanh Nhan"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Nguyen Thi Thanh Nhan</h3>
              <p class="text-sm text-gray-600">East Asia University of Technology (Vietnam)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/UK - Dr. Muhammad Hammad Salee.jpg') }}" alt="Muhammad Hammad Saleem"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Muhammad Hammad Saleem</h3>
              <p class="text-sm text-gray-600">University of Salford, Manchester (UK)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/wataru.jpg') }}" alt="Wataru Oyama"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Wataru Oyama</h3>
              <p class="text-sm text-gray-600">Tokyo Denki University (Japan)</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Publicity Chairs -->
      <div class="mb-16">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-2 border-b-2 border-primary">Publicity Chairs</h2>
        <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/6. Phạm Ngọc Tuyển.jpg') }}" alt="Pham Ngoc Tuyen"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Pham Ngoc Tuyen</h3>
              <p class="text-sm text-gray-600">East Asia University of Technology (Vietnam)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/UK - Henry Senior.jpg') }}" alt="Henry Senior"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Henry Senior</h3>
              <p class="text-sm text-gray-600">University of Salford, Manchester (UK)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/Singapore - Dr. Shijian.jpg') }}" alt="Shijian"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Shijian</h3>
              <p class="text-sm text-gray-600">Nanyang Technological University (Singapore)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/Canada - Dr. Saqib Hakak.jpg') }}" alt="Saqib Hakak"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Saqib Hakak</h3>
              <p class="text-sm text-gray-600">University of New Brunswick (UNB) (Canada)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/Bahrain - Rowani Odum.jpg') }}" alt="Rowani Odum"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Rowani Odum</h3>
              <p class="text-sm text-gray-600">British University of Bahrain (UK)</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Organizing Chairs -->
      <div class="mb-16">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-2 border-b-2 border-primary">Organizing Chairs</h2>
        <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/8. Thái Thế Hùng.jpg') }}" alt="Thai The Hung"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Thai The Hung</h3>
              <p class="text-sm text-gray-600">East Asia University of Technology (Vietnam)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/9. Nguyễn Vĩnh An.jpg') }}" alt="Nguyen Vinh An"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Nguyen Vinh An</h3>
              <p class="text-sm text-gray-600">East Asia University of Technology (Vietnam)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/12. Nguyễn Thu Hà.jpg') }}" alt="Nguyen Thu Ha"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Nguyen Thu Ha</h3>
              <p class="text-sm text-gray-600">East Asia University of Technology (Vietnam)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/10. Phan Thị Yến.jpg') }}" alt="Phan Thi Yen"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Phan Thi Yen</h3>
              <p class="text-sm text-gray-600">East Asia University of Technology (Vietnam)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/11. Trần Thị Thu Trang.jpg') }}" alt="Tran Thi Thu Trang"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Tran Thi Thu Trang</h3>
              <p class="text-sm text-gray-600">East Asia University of Technology (Vietnam)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/Dr. Kaveh Kiani, UK.jpg') }}" alt="Kaveh Kiani"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Kaveh Kiani</h3>
              <p class="text-sm text-gray-600">University of Salford, Manchester (UK)</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Technical Chair -->
      <div class="mb-16">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-2 border-b-2 border-primary">Technical Chair</h2>
        <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/Nguyen Viet Hung.png') }}" alt="Nguyen Viet Hung"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Nguyen Viet Hung</h3>
              <p class="text-sm text-gray-600">East Asia University of Technology (Vietnam)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/Olayinka Adeboye.png') }}" alt="Olayinka Adeboye"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Olayinka Adeboye</h3>
              <p class="text-sm text-gray-600">University of Salford, Manchester (UK)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/Ta Quang Hung.png') }}" alt="Ta Quang Hung"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Ta Quang Hung</h3>
              <p class="text-sm text-gray-600">East Asia University of Technology (Vietnam)</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Track Chairs -->
      <div class="mb-16">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 pb-2 border-b-2 border-primary">Track Chairs</h2>
        <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/Nguyen_Huu_Phat.png') }}" alt="Nguyen Huu Phat"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Nguyen Huu Phat</h3>
              <p class="text-sm text-gray-600">Hanoi University of Science and Technology (Vietnam)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/Le_Nhu_Quynh.png') }}" alt="Luc Nhu Quynh"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Luc Nhu Quynh</h3>
              <p class="text-sm text-gray-600">Academy of Cryptography Techniques (Vietnam)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/Bui_Ngoc_Dung.png') }}" alt="Bui Ngoc Dung"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Bui Ngoc Dung</h3>
              <p class="text-sm text-gray-600">University of Transport and Communications (Vietnam)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/Nguyen_Hai_Anh.png') }}" alt="Nguyen Hai Anh"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Nguyen Hai Anh</h3>
              <p class="text-sm text-gray-600">Institute of Information Technology, Vietnam Academy of Science and
                Technology
                (Vietnam)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/Le_Tung_Cuong.png') }}" alt="Le Cung Tuong"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Le Cung Tuong</h3>
              <p class="text-sm text-gray-600">Ho Chi Minh City University of Technology (Vietnam)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/Truong_Cong_Doan.png') }}" alt="Truong Cong Doan"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Truong Cong Doan</h3>
              <p class="text-sm text-gray-600">International School, Vietnam National University (Vietnam)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/2. Nguyễn Nam Hoàng.jpg') }}" alt="Nguyen Nam Hoang"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Nguyen Nam Hoang</h3>
              <p class="text-sm text-gray-600">East Asia University of Technology (Vietnam)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/Nguyen Viet Hung.png') }}" alt="Nguyen Viet Hung"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Nguyen Viet Hung</h3>
              <p class="text-sm text-gray-600">East Asia University of Technology (Vietnam)</p>
            </div>
          </div>
          <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200 flex flex-col">
            <img src="{{ Storage::url('committees/Vu Khanh Quy.png') }}" alt="Vu Khanh Quy"
              class="w-full h-full mx-auto mb-4 object-cover aspect-[4/5]">
            <div class="flex flex-col justify-center">
              <h3 class="font-bold text-gray-900 mb-1">Vu Khanh Quy</h3>
              <p class="text-sm text-gray-600">Hung Yen University of Technology and Education (Vietnam)</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection