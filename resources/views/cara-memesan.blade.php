@extends('layouts.app')

@section('title', 'Cara Memesan Tiket')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">

    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="text-3xl font-bold text-gray-800">Cara Memesan Tiket</h1>
        <p class="mt-4 text-gray-600 max-w-2xl mx-auto">
            Ikuti langkah-langkah berikut untuk memesan tiket acara dengan mudah. Pastikan Anda sudah menyiapkan data diri yang lengkap dan metode pembayaran yang tersedia.
        </p>
    </div>

    <!-- Section Demo -->
    <section class="feature-section">
        <div class="feature-container">
            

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

    <!-- Step List -->
    <div class="space-y-8 mt-10">
        <!-- Step 1 -->
        <div class="step-card bg-white">
            <div class="step-number bg-blue-500">1</div>
            <div>
                <h3 class="step-title text-blue-500">
                    <i class="fa-solid fa-calendar-check"></i> Pilih Acara
                </h3>
                <p class="text-gray-600">
                    Buka halaman 
                    <a href="{{ url('/#upcoming-events') }}" class="text-blue-500 hover:underline">
                        Daftar Acara
                    </a> 
                    dan pilih acara yang ingin Anda hadiri.
                </p>
            </div>
        </div>

        <!-- Step 2 -->
        <div class="step-card bg-white">
            <div class="step-number bg-green-500">2</div>
            <div>
                <h3 class="step-title text-green-500">
                    <i class="fa-solid fa-ticket"></i> Pilih Kategori Tiket
                </h3>
                <p class="text-gray-600">
                    Tentukan kategori tiket sesuai kebutuhan (misalnya Early Bird, Presale, atau VIP) dan jumlah tiket yang diinginkan.
                </p>
            </div>
        </div>

        <!-- Step 3 -->
        <div class="step-card bg-white">
            <div class="step-number bg-purple-500">3</div>
            <div>
                <h3 class="step-title text-purple-500">
                    <i class="fa-solid fa-user"></i> Isi Data Pengunjung
                </h3>
                <p class="text-gray-600">
                    Masukkan data lengkap setiap pengunjung sesuai jumlah tiket yang dipesan, termasuk nama dan email.
                </p>
            </div>
        </div>

        <!-- Step 4 -->
        <div class="step-card bg-white">
            <div class="step-number bg-orange-500">4</div>
            <div>
                <h3 class="step-title text-orange-500">
                    <i class="fa-solid fa-credit-card"></i> Lanjut ke Pembayaran
                </h3>
                <p class="text-gray-600">
                    Klik tombol <strong>Checkout</strong> dan pilih metode pembayaran yang tersedia, seperti QRIS, transfer bank, atau e-wallet.
                </p>
            </div>
        </div>

        <!-- Step 5 -->
        <div class="step-card bg-white">
            <div class="step-number bg-pink-500">5</div>
            <div>
                <h3 class="step-title text-pink-500">
                    <i class="fa-solid fa-envelope-open-text"></i> Konfirmasi Pembayaran
                </h3>
                <p class="text-gray-600">
                    Setelah membayar, sistem akan otomatis memverifikasi transaksi Anda. Anda akan menerima tiket melalui email dalam bentuk PDF dan barcode.
                </p>
            </div>
        </div>
    </div>

    <!-- Catatan -->
    <div class="mt-12 p-5 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-700 flex items-start gap-3 fade-in">
        <i class="fa-solid fa-circle-info text-2xl mt-1"></i>
        <p><strong>Catatan:</strong> Pastikan email yang Anda masukkan benar, karena tiket akan dikirim ke alamat tersebut.</p>
    </div>
</div>

<!-- CSS -->
<style>
/* 🌈 Section tanpa background */
.feature-section {
  background: transparent;
  padding: 80px 10%;
  overflow: hidden;
}

/* ⚙️ Layout utama */
.feature-container {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 60px;
  flex-wrap: wrap;
}

/* ✏️ Teks kiri */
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
  line-height: 1.4;
  max-width: 460px;
}

/* 📱 Tampilan Demo */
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

.demo-scaler {
  width: 390px;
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

.overlay {
  position: absolute;
  inset: 0;
  background: transparent;
  z-index: 10;
}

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

/* 📋 Step Card */
.step-card {
  display: flex;
  align-items: start;
  gap: 1rem;
  border-radius: 1rem;
  box-shadow: 0 10px 20px rgba(0,0,0,0.05);
  padding: 1.5rem;
  transition: all 0.3s ease;
}

.step-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 25px rgba(0,0,0,0.1);
}

.step-number {
  flex-shrink: 0;
  width: 3rem;
  height: 3rem;
  border-radius: 9999px;
  color: #fff;
  font-weight: bold;
  font-size: 1.125rem;
  display: flex;
  align-items: center;
  justify-content: center;
}

.step-title {
  font-size: 1.125rem;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

/* ✨ Animasi Scroll */
.fade-in {
  opacity: 0;
  transform: translateY(20px);
  transition: all 0.6s ease-out;
}
.fade-in.show {
  opacity: 1;
  transform: translateY(0);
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

<!-- JS: Animasi Scroll -->
<script>
document.addEventListener("DOMContentLoaded", () => {
  const elements = document.querySelectorAll(".fade-in");
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("show");
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.2 });

  elements.forEach(el => observer.observe(el));
});
</script>
@endsection
