@extends('layouts.app')

@section('title', 'ConcertGo - Home')

@section('content')

<div class="px-4 lg:px-8 xl:px-16 2xl:px-24 py-6 font-sans bg-gray-50">
  
  <!-- 🔹 SLIDER BANNER - More Compact -->
  <div class="mb-8" data-aos="fade-up" data-aos-duration="800">
    <div class="swiper mySwiper rounded overflow-hidden shadow-md">
      <div class="swiper-wrapper">
        @foreach(['slider1.jpg'=>'Find & Buy Tickets','slider2.jpg'=>'Book Your Spot','slider3.jpg'=>'Unforgettable Experiences'] as $img=>$title)
          <div class="swiper-slide relative group">
            <img src="{{ asset($img) }}" class="w-full h-48 sm:h-52 md:h-60 lg:h-64 object-cover transition-transform duration-500 group-hover:scale-105" alt="{{ $title }}">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/30 to-transparent flex flex-col justify-end p-5">
              <h2 class="text-white text-2xl md:text-3xl font-bold mb-1">{{ $title }}</h2>
              <p class="text-white/90 text-sm">For Your Favorite Concerts and Events</p>
            </div>
          </div>
        @endforeach
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>

  <section class="feature-section">
  <div class="feature-container">
    <!-- Kiri -->
    <div class="feature-text">
      <h7 class="feature-title">ConcertGo</h2>
      <p class="feature-desc">
        Selamat Datang.😊😊😊😊
      </p>
      <p class="feature-desc">
        Silahkan pilih tiket yang ingin anda beli
      </p>
    </div>

    <!-- Kanan (Demo HP) -->
    <div class="feature-demo">
      <div class="phone-wrapper">
        <div class="demo-scaler">
          <iframe 
            src="{{ asset('demo/demo.html') }}" 
            class="demo-frame"
            allow="autoplay"
            scrolling="no"
            loading="lazy">
          </iframe>
        </div>
        <div class="overlay"></div>
      </div>
      <div class="reflection"></div>
    </div>
  </div>
</section>

<style>
/* 🌈 Background section */
.feature-section {
  background: linear-gradient(120deg, #f2f7d5, #dff2d2);
  padding: 80px 10%;
  overflow: hidden;
}

/* ⚙️ Layout */
.feature-container {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 60px;
  flex-wrap: wrap;
}

/* ✏️ Teks di kiri */
.feature-text {
  flex: 1;
  min-width: 260px;
}

.feature-title {
  font-size: 2.5rem;
  font-weight: 700;
  color: #745d00;
  margin-bottom: 16px;
}

.feature-desc {
  font-size: 1rem;
  color: rgba(105, 104, 104, 0.67);
  line-height: 1;
  max-width: 460px;
}

/* 📱 Frame HP */
.feature-demo {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.phone-wrapper {
  position: relative;
  width: 220px;
  height: 480px;
  border-radius: 25px;
  overflow: hidden;
  background: #000;
  box-shadow: 0 20px 40px rgba(0,0,0,0.25);
  transform: perspective(1000px) rotateY(-12deg) rotateX(4deg);
  transition: transform 0.6s ease, box-shadow 0.6s ease;
}

.phone-wrapper:hover {
  transform: perspective(1000px) rotateY(-5deg) rotateX(0deg) scale(1.02);
  box-shadow: 0 25px 60px rgba(0,0,0,0.35);
}

/* 🔍 Isi iframe dikecilkan */
.demo-scaler {
  width: 390px; /* ukuran asli */
  height: 844px;
  transform: scale(0.58);
  transform-origin: top left;
}

.demo-frame {
  width: 390px;
  height: 844px;
  border: none;
  overflow: hidden;
  pointer-events: none;
}

.demo-frame::-webkit-scrollbar {
  display: none;
}

/* 🔒 Overlay agar user tidak bisa scroll */
.overlay {
  position: absolute;
  inset: 0;
  background: transparent;
  z-index: 10;
}

/* ✨ Efek refleksi bawah */
.reflection {
  width: 160px;
  height: 60px;
  margin-top: 25px;
  background: linear-gradient(to bottom, rgba(0,0,0,0.2), transparent);
  filter: blur(12px);
  border-radius: 50%;
  transform: scaleX(1.1);
  opacity: 0.3;
}

/* 📱 Responsif */
@media (max-width: 900px) {
  .feature-container {
    flex-direction: column;
    text-align: center;
  }

  .phone-wrapper {
    margin-top: 40px;
    transform: perspective(1000px) rotateY(0deg) rotateX(0deg);
  }

  .demo-scaler {
    transform: scale(0.7);
  }
}
</style>

  <!-- 🔹 UPCOMING SHOWS - Compact Header -->
  <div id="upcoming-events" class="mb-5" data-aos="fade-right" data-aos-duration="800">
    <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-1">Event</h1>
    <div class="h-1 w-16 bg-orange rounded"></div>
  </div>


  <!-- 🔹 Grid Event Card - Compact Style Like Yesplis -->
  <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-5">
    @forelse($events as $event)
      <div class="event-card bg-white rounded shadow-sm hover:shadow-lg w-full flex flex-col overflow-hidden transition duration-300 border border-gray-100"
           data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">

        {{-- Poster - Landscape/Square Ratio seperti Yesplis --}}
        <div class="relative w-full h-36 sm:h-40 md:h-44 overflow-hidden bg-gray-100">
          @if($event->poster && file_exists(public_path($event->poster)))
            <img src="{{ asset($event->poster) }}" alt="{{ $event->title }}" class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
          @else
            <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">
              Poster tidak tersedia
            </div>
          @endif
        </div>

        <div class="flex flex-col flex-1 p-3">
          <h2 class="text-sm md:text-base font-bold text-gray-900 mb-2 line-clamp-2 leading-tight">{{ $event->title }}</h2>
          
          <div class="space-y-1 mb-3">
            <p class="text-xs text-gray-600 flex items-start">
              <i class="fa-solid fa-calendar text-orange mt-0.5 mr-1.5 flex-shrink-0"></i>
              <span class="line-clamp-1">{{ \Carbon\Carbon::parse($event->date)->translatedFormat('d F Y') }}</span>
            </p>
            <p class="text-xs text-gray-600 flex items-start">
              <i class="fa-solid fa-location-dot text-orange mt-0.5 mr-1.5 flex-shrink-0"></i>
              <span class="line-clamp-2">{{ $event->location }}</span>
            </p>
          </div>

          <div class="mt-auto pt-2 border-t border-gray-100">
            <p class="text-xs text-gray-500 mb-1">Mulai Dari</p>
            <p class="text-base md:text-lg font-bold text-gray-900 mb-2">
              @if ($event->tickets->count() > 0)
                Rp {{ number_format($event->tickets->first()->price, 0, ',', '.') }}
              @else
                -
              @endif
            </p>

            <a href="{{ route('info.show', ['id' => $event->id]) }}" 
               class="block w-full text-center bg-orange hover:bg-orange/90 text-white text-xs md:text-sm font-semibold py-2 px-3 rounded transition duration-300 shadow-sm hover:shadow-md">
              Lihat Detail
            </a>
          </div>
        </div>
      </div>
    @empty
      <p class="text-gray-600 col-span-full text-center py-8" data-aos="fade-up">Belum ada event yang tersedia.</p>
    @endforelse
  </div>
</div>

<!-- Swiper Init Script -->
<script>
  const swiper = new Swiper('.mySwiper', {
    loop: true,
    slidesPerView: 1,
    spaceBetween: 0,
    autoplay: { delay: 4000 },
    pagination: { el: '.swiper-pagination', clickable: true },
  });
</script>

<!-- AOS Init -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ once: true, offset: 50 });
</script>

<style>
  .line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  
  .line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  
  .swiper-pagination-bullet {
    background: white;
    opacity: 0.5;
  }
  
  .swiper-pagination-bullet-active {
    background: white;
    opacity: 1;
  }
</style>

@endsection