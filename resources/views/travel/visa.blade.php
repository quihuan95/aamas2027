@extends('layouts.app')

@section('title', 'Vietnam Visa - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-justify">
      <h1 class="text-4xl font-bold text-gray-900 mb-8">Vietnam Visa</h1>
      <div class="prose prose-lg max-w-none">
        <h2 class="text-2xl font-bold text-primary mb-4">VISA EXEMPTION FOR ENTERING VIETNAM</h2>
        <p class="text-lg text-gray-600 leading-relaxed mb-6">
          <span class="font-bold">Foreigners in the following cases may enter Vietnam without a visa under certain conditions:</span>
          Foreign nationals from the following 17 countries, as well as, <span class="font-bold">, officials of the ASEAN Secretariat are eligible: Belarus, Chile, Denmark, Finland,
            France, Germany, Italy, Japan, Kazakhstan, South Korea, Kyrgyzstan, Norway, Panama, Russia, Spain, Sweden, and the United Kingdom.</span>
        </p>
        <p class="text-lg text-gray-600 leading-relaxed mb-6">
          In addition, Vietnam exempts visas for countries with bilateral agreements such as <span class="font-bold">Thailand, Cambodia, Malaysia, Indonesia, Singapore, Laos, the
            Philippines, Myanmar, Brunei, etc. </span>
          for a certain period of stay.
        </p>
        <p class="text-lg text-gray-600 leading-relaxed mb-6">
          Passengers can get further information on the website: <a target="blank" class="underline text-primary"
            href="https://lanhsuvietnam.gov.vn/Lists/BaiViet/B%C3%A0i%20vi%E1%BA%BFt/DispForm.aspx?List=dc7c7d75%2D6a32%2D4215%2Dafeb%2D47d4bee70eee&ID=306">List of visa exemptions
            for Vietnam</a>
        </p>

        <h2 class="text-2xl font-bold text-primary mb-4">VIET NAM E-VISA</h2>

        <h3 class="text-xl font-bold mb-3 mt-6 text-gray-600">General Information:</h3>
        <ul class="list-disc list-outside text-lg text-gray-600 pl-7 leading-relaxed mb-6 space-y-2">
          <li>A Vietnamese visa is a travel document issued by the competent Vietnamese authorities, granting permission to enter and travel within Vietnam</li>
          <li>A Vietnam e-Visa is valid for up to 90 days and allows either single or multiple entries.</li>
          <li>The e-Visa is available for foreign passport holders who do not fall under the provisions of <a target="blank"
              href="https://cdn.websitehoinghi.com/aicfm18/Clauses%201,%202,%203,%20and%204%20of%20Article%208.pdf" class="underline text-primary">Clauses 1, 2, 3, and 4 of Article
              8</a> of the Law on Entry, Exit, Transit, and Residence of Foreigners in Vietnam</li>
          <li>The e-Visa application fee must be paid through the e-Visa portal's e-payment gateway and is non-refundable, even if the visa is not granted.</li>
          <li>E-Visa fees: <span class="font-bold">25 USD for a single-entry visa / 50 USD for a multiple-entry visa.</span></li>
          <li>Foreigners using an e-Visa must enter and exit Vietnam through designated international border gates approved by the Government <br /> <a target="blank"
              href="https://cdn.websitehoinghi.com/aicfm18/list%20of%20border%20gates.pdf" class="underline text-primary">List of border gates</a>.</li>
        </ul>

        <h3 class="text-xl font-bold mb-3 text-gray-600 mt-6">Steps to apply for an e-Visa</h3>
        <ol class="list-none list-inside text-lg text-gray-600 leading-relaxed mb-6 space-y-3">
          <li><span class="font-bold">STEP 1 - Fill out the Application form:</span> Fill out the Application form accurately</li>
          <li><span class="font-bold">STEP 2 - Complete payment:</span> Submit the visa application fee along with your application</li>
          <li><span class="font-bold">STEP 3 - Receive e-Visa online:</span> Receive the result of the application via email or the e-Visa Viet Nam homepage</li>
        </ol>

        <div class="flex items-center justify-center mt-14">
          <a target="blank" href="https://evisa.gov.vn/" style="background: linear-gradient(to right, #9b0107, #77060b);"
            class="text-white text-xl font-bold py-2 px-4 rounded-md cursor-pointer hover:scale-105 transition-transform duration-300">
            CLICK HERE TO APPLY E-VISA NOW
          </a>
        </div>
      </div>
    </div>
  </section>
@endsection
