@extends('layouts.app')

@section('title', 'About Hanoi - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-justify">
      <h1 class="text-4xl font-bold text-gray-900 mb-8">About Hanoi</h1>
      <div class="prose prose-lg max-w-none">
        <img src="https://image-tc.galaxy.tf/wijpeg-1n8c7t9k6mxea1b9dxrd4ubzd/hanoi-top-10-attractions.jpg?width=1920" alt="Hanoi Top 10 Attractions"
          class="w-full h-full max-h-[600px] object-cover">
        <p class="text-lg text-gray-600 leading-relaxed mt-4 mb-6">
          Hanoi, the capital of Vietnam, is located in the northern part of the country. It serves as the political, cultural, and historical heart of Vietnam, with a population of
          over 8 million people. The city is known for its centuries-old architecture, rich cultural heritage, and a unique blend of traditional charm and modern development.
        </p>

        <p class="text-lg text-gray-600 leading-relaxed mb-6">
          <span class="font-bold">Population</span>: Approximately <span class="font-bold">8.3 million</span> people <br />
          <span class="font-bold">Religion / Ethnic & Religious Composition</span>: <br />
          Hanoi is predominantly inhabited by the <span class="font-bold">Kinh (Viet) ethnic group</span>, with small communities of other ethnic minorities. <br />
          The main religions include <span class="font-bold">Buddhism, folk religions, Christianity (Catholicism and Protestantism)</span>, while a large proportion of the population identifies as <span class="font-bold">non-religious</span>.
          <span class="font-bold">Languages</span>: Vietnamese (official/local language). English — plus other foreign languages — are commonly used in main tourist areas. <br />
          <span class="font-bold">Local Time</span>: Hanoi City is seven (7) hours ahead of Greenwich Mean Time (GMT+7). <br />
          <span class="font-bold">Surface Area</span>: Approximately <span class="font-bold">3,359 km²</span>.
        </p>

        <div>
          <h2 class="text-2xl font-bold text-primary mb-4">Tourist Attractions</h2>
          <div class="space-y-4">
            <x-image-text-left 
              image="https://vietnamtravel.com/images/2020/07/hoan-kiem-lake-hanoi-1.jpg"
              image-alt="Hoan Kiem Lake & The Huc Bridge"
              title="Hoan Kiem Lake & The Huc Bridge"
              content="<p>The symbolic heart of Ha Noi, where the iconic red Huc Bridge gracefully leads to the historic Ngoc Son Temple, creating one of the city's most picturesque landmarks.</p>"
            />

            <x-image-text-left 
              image="http://redsvn.net/wp-content/uploads/2019/12/Nha-tho-Lon-Ha-Noi-03.jpg"
              image-alt="St. Joseph's Cathedral"
              title="St. Joseph's Cathedral"
              content="<p>A majestic neo-Gothic landmark in the heart of Ha Noi, admired for its grand architecture, historic charm, and lively surrounding atmosphere.</p>"
            />

            <x-image-text-left 
              image="https://www.vietvisiontravel.com/wp-content/uploads/2017/06/Hanoi-Old-Quarter-1.jpg"
              image-alt="The Old Quarter"
              title="The Old Quarter"
              content="<p>A timeless maze of more than 36 historic streets, each rooted in traditional crafts and trades, capturing the vibrant rhythm of local life and Hanoi's legendary street food culture.</p>"
            />

            <x-image-text-left 
              image="https://www.hanoilocaltour.com/wp-content/uploads/Thang-Long-Water-Puppet-Theatre-Hanoi-local-tours.jpg"
              image-alt="Thang Long Water Puppet Theatre"
              title="Thang Long Water Puppet Theatre"
              content="<p>The premier venue to experience Vietnam's unique and captivating tradition of water puppetry.</p>"
            />

            <x-image-text-left 
              image="https://tse1.mm.bing.net/th/id/OIP.8OJICbcZXNyW3CuHl6eehAHaE8?rs=1&pid=ImgDetMain&o=7&rm=3"
              image-alt="Hoa Lo Prison Museum"
              title="Hoa Lo Prison Museum"
              content="<p>Historically known as the 'Hanoi Hilton', offering a sobering look into Vietnam's colonial and war-time history.</p>"
            />

            <x-image-text-left 
              image="https://tse4.mm.bing.net/th/id/OIP.mwH4N5bbDsArIf7zP-dlIgHaE7?rs=1&pid=ImgDetMain&o=7&rm=3"
              image-alt="Ho Chi Minh Mausoleum"
              title="Ho Chi Minh Mausoleum"
              content="<p>The final resting place of President Ho Chi Minh, a site of profound historical and political significance in Viet Nam.</p>"
            />

            <x-image-text-left 
              image="https://www.roadaffair.com/wp-content/uploads/2019/08/one-pillar-pagoda-hanoi-vietnam-shutterstock_309813305.jpg"
              image-alt="One Pillar Pagoda"
              title="One Pillar Pagoda"
              content="<p>An iconic Buddhist monument built on a single stone pillar, symbolizing purity and harmony, and one of Ha Noi's most distinctive cultural landmarks.</p>"
            />

            <x-image-text-left 
              image="https://www.vietnamairlines.com/~/media/SEO-images/hanoi-sites-to-visit/temple-of-literature.jpg?la=en"
              image-alt="Temple of Literature"
              title="Temple of Literature"
              content="<p>Viet Nam's first national university, dedicated to Confucius, and celebrated as a timeless masterpiece of traditional Vietnamese architecture and scholarship.</p>"
            />

            <x-image-text-left 
              image="https://statics.vinpearl.com/Imperial-Citadel-of-Thang-Long-02_1694340388.jpg"
              image-alt="Imperial Citadel of Thang Long"
              title="Imperial Citadel of Thang Long"
              content="<p>A UNESCO World Heritage Site featuring remarkable archaeological remains that reflect the rich history of ancient Hanoi.</p>"
            />

            <x-image-text-left 
              image="https://app-api.glodival.vn/storage/4/images/west-lake-1749539315JFpzz.jpg"
              image-alt="West Lake"
              title="West Lake"
              content="<p>The largest lake in Hanoi, encircled by historic pagodas, luxury hotels, and charming cafes, and a popular destination for cycling, leisure, and relaxation.</p>"
            />

            <x-image-text-left 
              image="https://th.bing.com/th/id/R.6ec39878b9287945c97dd4794f78444e?rik=KIr136ZHQIXnfw&pid=ImgRaw&r=0"
              image-alt="Tran Quoc Pagoda"
              title="Tran Quoc Pagoda"
              content="<p>The oldest Buddhist pagoda in Hanoi, beautifully situated on a small peninsula of West Lake, renowned for its elegant architecture, ancient Bodhi tree, and serene atmosphere, making it a must-visit spiritual and cultural landmark.</p>"
            />

            <x-image-text-left 
              image="https://th.bing.com/th/id/R.f604e3411f65e633810247504b4ae624?rik=WSIUdO4aIxc1XQ&pid=ImgRaw&r=0"
              image-alt="Vietnam Museum of Ethnology"
              title="Vietnam Museum of Ethnology"
              content="<p>A leading cultural institution showcasing the diverse ethnic groups of Vietnam through rich exhibits and traditional architecture.</p>"
            />

            <x-image-text-left 
              image="https://hanoioldquarterguide.com/wp-content/uploads/2024/02/Bat-Trang-Pottery-Museum.jpg"
              image-alt="Bat Trang Pottery Village"
              title="Bat Trang Pottery Village"
              content="<p>A centuries-old traditional craft village renowned for its exquisite ceramics, showcasing the rich heritage of Vietnamese pottery.</p>"
            />

            <x-image-text-left 
              image="https://hanoioldquarterguide.com/wp-content/uploads/2024/03/Van-Phuc-Silk-Village.jpg"
              image-alt="Van Phuc Silk Village"
              title="Van Phuc Silk Village (Ha Dong Silk Village)"
              content="<p>Van Phuc Silk Village is one of the oldest and most famous traditional silk villages in Vietnam, with a history spanning over 1,000 years. It has long been regarded as the birthplace of Vietnamese silk weaving, producing high-quality silk that was once reserved for royal use and exported internationally.</p>"
            />

            <x-image-text-left 
              image="https://res.klook.com/images/fl_lossy.progressive,q_65/c_fill,w_1295,h_687/w_80,x_15,y_15,g_south_west,l_Klook_water_br_trans_yhcmh3/activities/kxjmdtehsxprvwu9qexv/HaNoiCityTourbyMiniBusTicket.jpg"
              image-alt="Bus City Tour"
              title="Bus City Tour"
              content="<p>Hanoi City Tour is a flexible and convenient ways for tourists to get around and visit top attractions in Hanoi with a choice of Open Big Bus. Tour 01 of Hanoi City Tour has a route through 25 streets with 13 stops, allowing visitors to enjoy 30 unique passing top sights of Hanoi, and to explore and experience the city in their own ways.</p><p class='mt-4'>For more details, please visit <a href='https://hanoicitytour.com.vn/About/Index' target='_blank' class='text-primary hover:text-primary-dark underline'>https://hanoicitytour.com.vn/About/Index</a></p>"
            />
          </div>
        </div>

        <div>
          <h2 class="text-2xl font-bold text-primary mb-4">Food & Culinary</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <x-image-card 
              image="https://cdn.hita.com.vn/storage/blog/am-thuc-doi-song/cach-nau-pho-3.jpeg"
              image-alt="Pho - Hanoi-style Beef or Chicken Noodle Soup"
              title="Pho – Hanoi-style Beef or Chicken Noodle Soup"
              content="<p>Pho is Vietnam's most iconic dish, originating in northern Vietnam. Hanoi-style pho is known for its clear, lightly seasoned broth, flat rice noodles, and simple toppings of beef (pho bo) or chicken (pho ga), emphasizing natural flavors rather than sweetness.</p>"
            />

            <x-image-card 
              image="https://i.pinimg.com/originals/9f/ea/7c/9fea7c43fc9e228fa5b792695a23baa9.jpg"
              image-alt="Bun Cha - Grilled Pork with Vermicelli and Herbs"
              title="Bun Cha – Grilled Pork with Vermicelli and Herbs"
              content="<p>A signature dish of Hanoi, bun cha consists of charcoal-grilled pork patties and sliced pork belly served with rice vermicelli, fresh herbs, and a tangy fish sauce dipping broth. It is traditionally enjoyed at lunchtime and reflects authentic Hanoi street food culture.</p>"
            />

            <x-image-card 
              image="https://shef.com/homemade-food/wp-content/uploads/vietnamese-french-baguette-banh-mi-bbq-pork-lemongrass-beef-pickled-vegetables.jpg"
              image-alt="Banh Mi - Vietnamese Baguette Sandwich"
              title="Banh Mi – Vietnamese Baguette Sandwich"
              content="<p>Banh mi combines French-influenced baguettes with Vietnamese fillings such as grilled meats, pâté, pickled vegetables, fresh herbs, and chili. Crispy on the outside and soft inside, it is a popular and convenient street food across Hanoi.</p>"
            />

            <x-image-card 
              image="https://cdn.vntrip.vn/cam-nang/wp-content/uploads/2017/08/cha-ca-La-Vong.jpg"
              image-alt="Cha Ca La Vong - Turmeric Grilled Fish"
              title="Cha Ca La Vong – Turmeric Grilled Fish (Hanoi Specialty)"
              content="<p>This famous Hanoi dish features grilled white fish marinated with turmeric and dill, served sizzling at the table with rice noodles, peanuts, and herbs. Originating from the Old Quarter, cha ca is considered a culinary heritage dish unique to Hanoi.</p>"
            />

            <x-image-card 
              image="https://atypikvietnam.com/wp-content/uploads/2022/04/B%C3%BAn-Thang-Recette-trucs-et-astuces-et-guide-complet-de-A-%C3%A0-Z.jpg"
              image-alt="Bun Thang - Delicate Noodle Soup with Chicken and Egg"
              title="Bun Thang – Delicate Noodle Soup with Chicken and Egg"
              content="<p>Bun thang is a refined traditional dish known for its clear, elegant broth and finely shredded toppings of chicken, egg, and herbs. Often associated with Hanoi's culinary sophistication, it was historically served during special occasions.</p>"
            />

            <x-image-card 
              image="https://www.hungryhuy.com/wp-content/uploads/banh-cuon-w-herbs-sauce.jpg"
              image-alt="Banh Cuon - Steamed Rice Rolls"
              title="Banh Cuon – Steamed Rice Rolls"
              content="<p>Banh Cuon is a traditional Hanoi dish made from thin sheets of steamed rice batter, delicately rolled and filled with minced pork and wood ear mushrooms. The rice sheets are soft, silky, and almost translucent, showcasing the skill required in their preparation.</p>"
            />

            <x-image-card 
              image="https://epicadventures.vn/wp-content/uploads/2024/12/Egg-Coffee-Display.jpg"
              image-alt="Egg Coffee - Hanoi Coffee Specialty"
              title="Egg Coffee (Ca Phe Trung) – Hanoi Coffee Specialty"
              content="<p>Egg coffee is a unique Hanoi invention made from strong Vietnamese coffee topped with a creamy foam of egg yolk and sugar. Rich and smooth, it offers a dessert-like experience and is a must-try specialty in Hanoi's cafés.</p>"
            />
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
