@extends('layouts.app')

@section('title', 'Transportation - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-justify">
      <h1 class="text-4xl font-bold text-gray-900 mb-8">Transportation</h1>
      <div class="prose prose-lg max-w-none">
        <h2 id="local-transportation" class="text-2xl font-bold text-primary mb-4 scroll-mt-20">LOCAL TRANSPORTATION</h2>
        <p class="text-lg text-gray-600 leading-relaxed mb-6">
          Noi Bai International Airport (HAN) is about 30 km north of the city center. Traveling from HAN to the city center is easy because there are plenty of transportation
          options.
        </p>
        <h2 id="taxi" class="text-2xl font-bold text-primary mb-4 scroll-mt-20">TAXI</h2>
        <p class="text-lg text-gray-600 leading-relaxed mb-6">
          Taxi service is provided for all flights of the day, including weekends and holidays. Taxis at HAN are easy to find. They wait for passengers in front of the domestic and
          international arrivals halls. Taxi fares are calculated according to the meter for the departure from HAN to the city center and should be around 300,000 to 350,000 VND.
          The way from Hanoi to the airport is often discounted by 40-50% compared to the charge calculated according to the meter.
        </p>
        <p class="text-lg text-gray-600 leading-relaxed mb-6">
          There are 12 concessionaire taxi firms at HAN. Here are some popular taxi companies:
          <span class="font-bold">AIRPORT TAXI, NOIBAI TAXI, TAXI GROUP, TAXI MAI LINH, TAXI G7 and XANH SM AIRPORT TAXI</span>
        </p>
        <h2 id="private-car-service" class="text-2xl font-bold text-primary mb-4 scroll-mt-20">PRIVATE CAR SERVICE</h2>
        <p class="text-lg text-gray-600 leading-relaxed mb-6">
          Hoa Binh Group provides private car service from Noi Bai International Airport to the hotel and vice versa. The driver holding a card bearing your name will meet you at the
          pick-up area (outside the Terminal), escort you, and help with the luggage to the awaiting vehicle. The driver will arrive on time based on the flight times, thereby
          avoiding complications due to time variations.
        </p>

        <div class="bg-gray-900 h-fit text-gray-600 w-full grid grid-cols-12 gap-[1px] p-[1px]">
          <div class="bg-white col-span-3 font-bold items-center justify-center text-center h-10 hidden lg:flex">Service</div>
          <div class="bg-white col-span-4 font-bold items-center justify-center text-center h-10 hidden lg:flex">Type of car</div>
          <div class="bg-white col-span-3 font-bold items-center justify-center text-center h-10 hidden lg:flex">Rate</div>
          <div class="bg-white col-span-2 font-bold items-center justify-center text-center h-10 hidden lg:flex"></div>

          <div class="bg-white col-span-12 font-bold items-center justify-center text-center h-10 lg:hidden flex">Airport transfer in Hanoi</div>

          <div class="bg-white col-span-3 font-bold hidden lg:flex items-center justify-center text-center h-ful py-3">Airport transfer in Hanoi</div>
          <div class="bg-gray-900 col-span-12 lg:col-span-9 flex flex-col h-full gap-[1px]">
            <div class="grid grid-cols-9 gap-[1px]">
              <div class="col-span-3 lg:hidden bg-white flex flex-col items-center justify-center text-center py-3">
                <div class="font-bold">Type of car</div>
              </div>
              <div class="col-span-6 lg:col-span-4 bg-white flex flex-col items-center justify-center text-center py-3">
                <div class="font-bold">4-seat car</div>
                <div class="text-[15px] lg:text-[17px]">(Maximum 2 passengers and luggage)</div>
              </div>
              <div class="col-span-3 lg:hidden bg-white flex flex-col items-center justify-center text-center py-3">
                <div class="font-bold">Rate</div>
              </div>
              <div class="col-span-6 lg:col-span-3 bg-white flex flex-col items-center justify-center text-center py-3">
                <div class="font-bold text-red-600">VND 600,000+/car/way</div>
              </div>
              <div class="col-span-9 lg:col-span-2 bg-white flex flex-col items-center justify-center text-center py-3">
                <a class="font-bold text-blue-600 underline hover:text-blue-800" target="_blank" rel="noopener noreferrer" href="https://vi.bookandpay.vn/book-transport/77">BOOK NOW</a>
              </div>
            </div>
            <div class="grid grid-cols-9 gap-[1px]">
              <div class="col-span-3 lg:hidden bg-white flex flex-col items-center justify-center text-center py-3">
                <div class="font-bold">Type of car</div>
              </div>
              <div class="col-span-6 lg:col-span-4 bg-white flex flex-col items-center justify-center text-center py-3">
                <div class="font-bold">7-seat car</div>
                <div class="text-[15px] lg:text-[17px]">(Maximum 4 passengers and luggage)</div>
              </div>
              <div class="col-span-3 lg:hidden bg-white flex flex-col items-center justify-center text-center py-3">
                <div class="font-bold">Rate</div>
              </div>
              <div class="col-span-6 lg:col-span-3 bg-white flex flex-col items-center justify-center text-center py-3">
                <div class="font-bold text-red-600">VND 700,000+/car/way</div>
              </div>
              <div class="col-span-9 lg:col-span-2 bg-white flex flex-col items-center justify-center text-center py-3">
                <a class="font-bold text-blue-600 underline hover:text-blue-800" target="_blank" rel="noopener noreferrer" href="https://vi.bookandpay.vn/book-transport/78">BOOK NOW</a>
              </div>
            </div>
            <div class="grid grid-cols-9 gap-[1px]">
              <div class="col-span-3 lg:hidden bg-white flex flex-col items-center justify-center text-center py-3">
                <div class="font-bold">Type of car</div>
              </div>
              <div class="col-span-6 lg:col-span-4 bg-white flex flex-col items-center justify-center text-center py-3">
                <div class="font-bold">16-seat van</div>
                <div class="text-[15px] lg:text-[17px]">(Maximum 8 passengers and luggage)</div>
              </div>
              <div class="col-span-3 lg:hidden bg-white flex flex-col items-center justify-center text-center py-3">
                <div class="font-bold">Rate</div>
              </div>
              <div class="col-span-6 lg:col-span-3 bg-white flex flex-col items-center justify-center text-center py-3">
                <div class="font-bold text-red-600">VND 1,100,000+/car/way</div>
              </div>
              <div class="col-span-9 lg:col-span-2 bg-white flex flex-col items-center justify-center text-center py-3">
                <a class="font-bold text-blue-600 underline hover:text-blue-800" target="_blank" rel="noopener noreferrer" href="https://vi.bookandpay.vn/book-transport/79">BOOK NOW</a>
              </div>
            </div>
            <div class="grid grid-cols-9 gap-[1px]">
              <div class="col-span-3 lg:hidden bg-white flex flex-col items-center justify-center text-center py-3">
                <div class="font-bold">Type of car</div>
              </div>
              <div class="col-span-6 lg:col-span-4 bg-white flex flex-col items-center justify-center text-center py-3">
                <div class="font-bold">29-seat van</div>
                <div class="text-[15px] lg:text-[17px]">(Maximum 18 passengers and luggage)</div>
              </div>
              <div class="col-span-3 lg:hidden bg-white flex flex-col items-center justify-center text-center py-3">
                <div class="font-bold">Rate</div>
              </div>
              <div class="col-span-6 lg:col-span-3 bg-white flex flex-col items-center justify-center text-center py-3">
                <div class="font-bold text-red-600">VND 1,600,000+/car/way</div>
              </div>
              <div class="col-span-9 lg:col-span-2 bg-white flex flex-col items-center justify-center text-center py-3">
                <a class="font-bold text-blue-600 underline hover:text-blue-800" target="_blank" rel="noopener noreferrer" href="https://vi.bookandpay.vn/book-transport/80">BOOK NOW</a>
              </div>
            </div>
          </div>
        </div>
        <div class="text-end italic font-light text-gray-600 mt-2">
          Rate excludes 10% VAT
        </div>
      </div>
    </div>
  </section>
@endsection
