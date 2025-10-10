@extends('layouts.app')

@section('title', 'ConcertGo - Home')

@section('content')
<style>
  /* Tema Light Mode */
  body { background-color: #f9f9f9; }
  .text-orange { color: #ff8800 !important; }
  .bg-orange { background-color: #ff8800 !important; }
  .btn-orange-pill { background-color: #ff8800; color: #fff; border-radius: 50px; transition: all 0.3s ease; }
  .btn-orange-pill:hover { background-color: #e67600; }
  
  /* Card event */
  .event-card { background-color: #fff; border: 1px solid #ffd27f; }
  .event-card:hover { box-shadow: 0 8px 20px rgba(255,136,0,0.3); transform: translateY(-4px); }

  /* Grid poster tetap normal, tanpa blur */
  .event-poster-grid { width: 100%; height: 220px; object-fit: cover; border-radius: 16px 16px 0 0; }
</style>

<div class="px-6 lg:px-16 xl:px-24 2xl:px-32 py-8 font-sans">

  <!-- 🔹 SLIDER BANNER -->
  <div class="mb-12" data-aos="fade-up" data-aos-duration="800">
    <div class="swiper mySwiper rounded-2xl overflow-hidden shadow-lg border border-orange/40">
      <div class="swiper-wrapper">
        @foreach(['slider1.jpg'=>'Find & Buy Tickets','slider2.jpg'=>'Book Your Spot','slider3.jpg'=>'Unforgettable Experiences'] as $img=>$title)
          <div class="swiper-slide relative group">
            <img src="{{ asset($img) }}" class="w-full h-60 sm:h-72 md:h-[22rem] lg:h-[26rem] object-cover transition-transform duration-500 group-hover:scale-105" alt="{{ $title }}">
            <div class="absolute inset-0 bg-gradient-to-t from-white/80 via-white/50 to-transparent flex flex-col justify-end p-6">
              <h2 class="text-orange text-3xl font-bold mb-2">{{ $title }}</h2>
              <p class="text-gray-600">For Your Favorite Concerts and Events</p>
            </div>
          </div>
        @endforeach
      </div>
      <div class="swiper-pagination mt-2"></div>
    </div>
  </div>

  <!-- 🔸 CTA: Cara Memesan -->
  <div class="mb-12" data-aos="fade-up" data-aos-duration="900" data-aos-delay="200">
    <a href="{{ url('/cara-memesan') }}" class="block transform transition duration-500 hover:scale-[1.02]">
      <img src="{{ asset('banner-cara-memesan.png') }}" alt="Cara Memesan Tiket" class="rounded-2xl w-full object-cover shadow-lg border border-orange/40 hover:shadow-orange/30">
    </a>
  </div>

  <!-- 🔹 UPCOMING SHOWS -->
  <div id="upcoming-events" class="mb-6 text-center" data-aos="fade-right" data-aos-duration="800">
    <h1 class="text-3xl font-extrabold text-orange mb-2 uppercase tracking-wide">Upcoming Events</h1>
    <div class="h-1 w-24 bg-orange mx-auto rounded"></div>
    <p class="text-gray-600 mt-3 text-sm">Find and buy tickets for your favorite concerts and live events</p>
  </div>

  <!-- 🔹 Grid Event Card Dinamis -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 justify-items-center">
    @forelse($events as $event)
      <div class="event-card rounded-2xl shadow-lg w-full max-w-sm flex flex-col overflow-hidden transition duration-300"
           data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">

        {{-- Poster tanpa blur --}}
        @if($event->poster && file_exists(public_path($event->poster)))
          <img src="{{ asset($event->poster) }}" alt="{{ $event->title }}" class="event-poster-grid">
        @else
          <div class="w-full h-56 bg-gray-200 flex items-center justify-center text-gray-400 text-sm">
            Poster tidak tersedia
          </div>
        @endif

        <div class="flex flex-col flex-1 p-5">
          <h2 class="event-title text-lg font-bold text-gray-800 mb-1">{{ $event->title }}</h2>
          <p class="text-gray-600 text-sm mb-1"><i class="fa-solid fa-location-dot text-orange me-1"></i>{{ $event->location }}</p>
          <p class="text-gray-600 text-sm mb-4"><i class="fa-solid fa-calendar text-orange me-1"></i>{{ \Carbon\Carbon::parse($event->date)->translatedFormat('d F Y') }}</p>
          <div class="mt-auto">
            <a href="{{ route('info.show', ['id' => $event->id]) }}" class="btn-orange-pill inline-block px-5 py-2 text-sm font-semibold shadow-md">
              More Info
            </a>
          </div>
        </div>
      </div>
    @empty
      <p class="text-gray-600 col-span-full text-center" data-aos="fade-up">Belum ada event yang tersedia.</p>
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
