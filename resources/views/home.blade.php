@extends('layouts.app')

@section('title', 'RSCTicket')

@section('content')
<div class="px-6 lg:px-16 xl:px-24 2xl:px-32 py-8 bg-black text-gray-100 font-sans fade-in">

  <!-- 🔹 SLIDER BANNER -->
  <div class="mb-12" data-aos="fade-up" data-aos-duration="800">
    <div class="swiper mySwiper rounded-2xl overflow-hidden shadow-2xl border border-yellow-500/40">
      <div class="swiper-wrapper">
        <!-- Slide 1 -->
        <div class="swiper-slide relative group">
          <img src="{{ asset('slider1.jpg') }}" 
               class="w-full h-60 sm:h-72 md:h-[22rem] lg:h-[26rem] object-cover transition-transform duration-500 group-hover:scale-105" 
               alt="Banner 1">
          <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent flex flex-col justify-end p-6">
            <h2 class="text-yellow-400 text-3xl font-bold mb-2">Find & Buy Tickets</h2>
            <p class="text-gray-300">For Your Favorite Concerts and Events</p>
          </div>
        </div>
        <!-- Slide 2 -->
        <div class="swiper-slide relative group">
          <img src="{{ asset('slider2.jpg') }}" 
               class="w-full h-60 sm:h-72 md:h-[22rem] lg:h-[26rem] object-cover transition-transform duration-500 group-hover:scale-105" 
               alt="Banner 2">
          <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent flex flex-col justify-end p-6">
            <h2 class="text-yellow-400 text-3xl font-bold mb-2">Book Your Spot</h2>
            <p class="text-gray-300">Discover Exciting Live Events</p>
          </div>
        </div>
        <!-- Slide 3 -->
        <div class="swiper-slide relative group">
          <img src="{{ asset('slider3.jpg') }}" 
               class="w-full h-60 sm:h-72 md:h-[22rem] lg:h-[26rem] object-cover transition-transform duration-500 group-hover:scale-105" 
               alt="Banner 3">
          <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent flex flex-col justify-end p-6">
            <h2 class="text-yellow-400 text-3xl font-bold mb-2">Unforgettable Experiences</h2>
            <p class="text-gray-300">Concerts, Festivals, and More</p>
          </div>
        </div>
      </div>
      <div class="swiper-pagination mt-2"></div>
    </div>
  </div>

  <!-- 🔸 CTA: Cara Memesan -->
  <div class="mb-12" data-aos="fade-up" data-aos-duration="900" data-aos-delay="200">
    <a href="{{ url('/cara-memesan') }}" class="block transform transition duration-500 hover:scale-[1.02]">
      <img src="{{ asset('banner-cara-memesan.png') }}" 
           alt="Cara Memesan Tiket" 
           class="rounded-2xl w-full object-cover shadow-2xl border border-yellow-500/40 hover:shadow-yellow-500/30">
    </a>
  </div>

  <!-- 🔹 UPCOMING SHOWS -->
  <div id="upcoming-events" class="mb-6 text-center" data-aos="fade-right" data-aos-duration="800">
    <h1 class="text-3xl font-extrabold text-yellow-400 mb-2 uppercase tracking-wide">
      Upcoming Events
    </h1>
    <div class="h-1 w-24 bg-yellow-500 mx-auto rounded"></div>
    <p class="text-gray-400 mt-3 text-sm">Find and buy tickets for your favorite concerts and live events</p>
  </div>

  <!-- 🔹 Grid Event Card Dinamis -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 justify-items-center">
    @forelse($events as $event)
      <div class="event-card bg-gray-900 rounded-2xl border border-yellow-500/30 shadow-lg w-full max-w-sm flex flex-col overflow-hidden transform transition duration-300 hover:shadow-yellow-400/30 hover:-translate-y-1"
           data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">

        {{-- Poster dengan fallback --}}
        @if($event->poster && file_exists(public_path($event->poster)))
          <img src="{{ asset($event->poster) }}" 
               alt="{{ $event->title }}" 
               class="w-full aspect-square object-cover bg-gray-800">
        @else
          <div class="w-full aspect-square bg-gray-700 flex items-center justify-center text-gray-400 text-sm">
            Poster tidak tersedia
          </div>
        @endif

        <div class="flex flex-col flex-1 p-5">
          <h2 class="event-title text-lg font-bold text-white mb-1">{{ $event->title }}</h2>
          <p class="text-gray-400 text-sm mb-1"><i class="fa-solid fa-location-dot text-yellow-400 me-1"></i>{{ $event->location }}</p>
          <p class="text-gray-400 text-sm mb-4"><i class="fa-solid fa-calendar text-yellow-400 me-1"></i>{{ \Carbon\Carbon::parse($event->date)->translatedFormat('d F Y') }}</p>
          <div class="mt-auto">
            <a href="{{ route('info.show', ['id' => $event->id]) }}"
               class="inline-block px-5 py-2 bg-yellow-400 text-black font-semibold text-sm rounded-full shadow-md hover:bg-yellow-300 transition">
              More Info
            </a>
          </div>
        </div>
      </div>
    @empty
      <p class="text-gray-400 col-span-full text-center" data-aos="fade-up">Belum ada event yang tersedia.</p>
    @endforelse
  </div>

</div>

<!-- Swiper Init Script -->
<script>
  const swiper = new Swiper('.mySwiper', {
    loop: true,
    slidesPerView: 2,
    spaceBetween: 16,
    slidesPerGroup: 1,
    autoplay: { delay: 4000 },
    pagination: { el: '.swiper-pagination', clickable: true },
    breakpoints: { 0: { slidesPerView: 1 }, 768: { slidesPerView: 2 } }
  });
</script>

<!-- AOS Init -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ once: true, offset: 50 });
</script>
@endsection
