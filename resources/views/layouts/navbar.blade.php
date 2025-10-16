@php
  use Illuminate\Support\Facades\Auth;
@endphp

<header class="sticky top-0 z-50 bg-white shadow-sm w-full border-b border-gray-200">
  <div class="px-4 lg:px-8 xl:px-16 2xl:px-24">
    <div class="flex justify-between items-center h-16">

      <!-- 🔹 Logo -->
      <a href="{{ url('/') }}" class="flex items-center space-x-2">
        <img src="{{ asset('logo.jpg') }}" alt="ConcertGo Logo" class="h-9 w-auto rounded-md shadow-sm">
        <span class="text-2xl md:text-3xl font-extrabold tracking-wide text-orange">ConcertGo</span>
      </a>

      <!-- 🔹 Search Bar - Desktop -->
      <div class="hidden md:flex flex-1 max-w-xl mx-8">
        <form action="{{ route('home') }}" method="GET" class="relative w-full">
          <input 
            type="text" 
            name="search" 
            id="event-search" 
            value="{{ request('search') }}"
            placeholder="Cari berdasarkan artis, acara, atau nama tempat"
            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 bg-white text-gray-800 text-sm 
                   focus:ring-2 focus:ring-orange focus:border-orange outline-none transition"/>
          <button type="submit" 
                  class="absolute right-2 top-1/2 -translate-y-1/2 bg-orange text-white p-2 rounded-md hover:bg-orange/90 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="11" cy="11" r="8"/>
              <line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
          </button>
        </form>
      </div>

      <!-- 🔹 Right Menu Desktop -->
      <nav class="hidden md:flex items-center space-x-6">
        <a href="{{ url('/cara-pembelian') }}" class="text-gray-700 hover:text-orange font-medium transition text-sm">
          Cara Pembelian
        </a>
        
        @if (Auth::check())
          <div class="relative">
            <button id="avatar-btn" class="focus:outline-none flex items-center gap-2 hover:opacity-80 transition">
              <img src="{{ Auth::user()->avatar ?? asset('default-avatar.png') }}"
                   alt="{{ Auth::user()->name ?? 'User' }}"
                   class="w-9 h-9 rounded-full border-2 border-gray-200 hover:border-orange transition">
              <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M19 9l-7 7-7-7"/>
              </svg>
            </button>

            <!-- Dropdown -->
            <div id="dropdown" class="hidden absolute right-0 mt-3 w-56 bg-white rounded-lg shadow-lg overflow-hidden z-50 border border-gray-200">
              <!-- User Info -->
              <div class="px-4 py-3 bg-gradient-to-r from-orange-50 to-yellow-50 border-b border-gray-200">
                <p class="text-sm font-semibold text-gray-900 truncate">{{ Auth::user()->name ?? 'User' }}</p>
                <p class="text-xs text-gray-600 truncate">{{ Auth::user()->email }}</p>
              </div>
              
              <!-- Menu Items -->
              <div class="py-1">
                <a href="{{ route('user.transactions') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-orange-50 hover:text-orange transition">
                  <i class="bi bi-clock-history text-lg"></i>
                  <span class="font-medium">Riwayat Transaksi</span>
                </a>
                
                <a href="#"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600 transition border-t border-gray-100">
                  <i class="bi bi-box-arrow-right text-lg"></i>
                  <span class="font-medium">Keluar</span>
                </a>
              </div>
              
              <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
              </form>
            </div>
          </div>
        @else
          <a href="{{ route('google.login') }}"
             class="border-2 border-orange text-orange hover:bg-orange hover:text-white font-semibold px-5 py-2 rounded-lg transition text-sm">
            Masuk
          </a>
        @endif
      </nav>

      <!-- 🔹 Mobile Menu Button -->
      <div class="md:hidden">
        <button id="menu-toggle" class="focus:outline-none p-2 rounded-md hover:bg-gray-100 transition">
          <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" stroke-width="2"
               viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- 🔹 Search Bar Mobile -->
    <div class="md:hidden pb-3">
      <form action="{{ route('home') }}" method="GET" class="relative w-full">
        <input 
          type="text" 
          name="search" 
          id="event-search-mobile" 
          value="{{ request('search') }}"
          placeholder="Cari event..."
          class="w-full px-4 py-2 rounded-lg border border-gray-300 bg-white text-gray-800 text-sm focus:ring-2 focus:ring-orange focus:border-orange outline-none transition"/>
        <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 bg-orange text-white p-1.5 rounded-md">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
               viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/>
            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
        </button>
      </form>
    </div>
  </div>

  <!-- 🔹 Mobile Menu Dropdown -->
  <div id="mobile-menu" class="hidden md:hidden px-4 pb-4 bg-white border-t border-gray-200 transition-all duration-300 ease-in-out">
    <a href="{{ url('/cara-pembelian') }}" class="block py-2.5 text-gray-700 hover:text-orange font-medium transition text-sm border-b border-gray-100">
      Cara Pembelian
    </a>

    @if (Auth::check())
      <div class="mt-4 pt-3 border-t border-gray-200">
        <div class="flex items-center gap-3 mb-3 p-3 bg-gradient-to-r from-orange-50 to-yellow-50 rounded-lg">
          <img src="{{ Auth::user()->avatar ?? asset('default-avatar.png') }}"
               alt="{{ Auth::user()->name ?? 'User' }}"
               class="w-12 h-12 rounded-full border-2 border-orange">
          <div>
            <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
            <p class="text-xs text-gray-600 truncate">{{ Auth::user()->email }}</p>
          </div>
        </div>
        
        <div class="space-y-2">
          <a href="{{ route('user.transactions') }}"
             class="flex items-center gap-3 p-3 text-gray-700 hover:bg-orange-50 hover:text-orange rounded-lg transition">
            <i class="bi bi-clock-history text-lg"></i>
            <span class="font-medium text-sm">Riwayat Transaksi</span>
          </a>
          
          <a href="#"
             onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();"
             class="flex items-center gap-3 p-3 text-red-600 hover:bg-red-50 rounded-lg transition">
            <i class="bi bi-box-arrow-right text-lg"></i>
            <span class="font-medium text-sm">Keluar</span>
          </a>
        </div>
        
        <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" class="hidden">
          @csrf
        </form>
      </div>
    @else
      <div class="mt-4 pt-3 border-t border-gray-200 space-y-2">
        <a href="{{ route('google.login') }}"
           class="block text-center bg-orange hover:bg-orange/90 text-white font-semibold px-4 py-2.5 rounded-lg shadow-sm transition">
          Masuk
        </a>
      </div>
    @endif
  </div>

  <style>
    #dropdown {
      animation: dropdownFade 0.2s ease-out;
    }
    @keyframes dropdownFade {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      // Mobile menu toggle
      const menuToggle = document.getElementById('menu-toggle');
      const menu = document.getElementById('mobile-menu');
      menuToggle?.addEventListener('click', () => menu.classList.toggle('hidden'));

      // Avatar dropdown
      const avatarBtn = document.getElementById('avatar-btn');
      const dropdown = document.getElementById('dropdown');
      if (avatarBtn && dropdown) {
        avatarBtn.addEventListener('click', (e) => {
          e.stopPropagation();
          dropdown.classList.toggle('hidden');
        });
        document.addEventListener('click', (e) => {
          if (!dropdown.contains(e.target) && !avatarBtn.contains(e.target)) {
            dropdown.classList.add('hidden');
          }
        });
      }
    });
  </script>
</header>
