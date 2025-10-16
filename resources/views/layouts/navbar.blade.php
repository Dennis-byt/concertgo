@php
  use Illuminate\Support\Facades\Auth;
@endphp

<header class="sticky top-0 z-50 bg-white shadow-sm w-full border-b border-gray-200">
  <div class="px-4 lg:px-8 xl:px-16 2xl:px-24">
    <div class="flex justify-between items-center h-16">

      <!-- 🔹 Logo -->
      <a href="{{ url('/') }}" class="flex items-center space-x-2">
        <img src="{{ asset('logo.jpg') }}" alt="ConcertGo Logo" class="h-9 w-auto rounded shadow-sm">
        <span class="text-2xl md:text-3xl font-extrabold tracking-wide text-orange">ConcertGo</span>
      </a>

      <!-- 🔹 Search Bar - Desktop (Center) -->
      <div class="hidden md:flex flex-1 max-w-xl mx-8">
        <div class="relative w-full">
          <input type="text" id="event-search" placeholder="Cari berdasarkan artis, acara, atau nama tempat"
                 class="w-full px-4 py-2.5 rounded border border-gray-300 bg-white text-gray-800 text-sm focus:ring-2 focus:ring-orange focus:border-orange outline-none transition"/>
          <button class="absolute right-2 top-1/2 -translate-y-1/2 bg-orange text-white p-2 rounded hover:bg-orange/90 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="11" cy="11" r="8"/>
              <line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
          </button>
        </div>
      </div>

      <!-- 🔹 Right Menu Desktop -->
      <nav class="hidden md:flex items-center space-x-6">
        <a href="{{ url('/') }}" class="text-gray-700 hover:text-orange font-medium transition text-sm">
          Cara Pembelian
        </a>
        <!-- 🔹 Login / Avatar -->
        @if (Auth::check())
          <div class="relative">
            <button id="avatar-btn" class="focus:outline-none">
              <img src="{{ Auth::user()->avatar ?? asset('default-avatar.png') }}"
                   alt="{{ Auth::user()->name ?? 'User' }}"
                   class="w-9 h-9 rounded-full border-2 border-gray-200 hover:border-orange transition">
            </button>

            <!-- Dropdown -->
            <div id="dropdown" class="hidden absolute right-0 mt-3 w-48 bg-white rounded shadow-lg overflow-hidden z-50 border border-gray-100">
              <div class="px-4 py-3 border-b border-gray-100">
                <p class="text-sm font-semibold text-gray-900 truncate">{{ Auth::user()->name ?? 'User' }}</p>
                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
              </div>
              <a href="#"
                 onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                 class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition">
                Logout
              </a>
              <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
              </form>
            </div>
          </div>
        @else
          <a href="{{ route('google.login') }}"
             class="border-2 border-orange text-orange hover:bg-orange hover:text-white font-semibold px-5 py-2 rounded transition text-sm">
            Masuk
          </a>
        @endif
      </nav>

      <!-- 🔹 Mobile Menu Button -->
      <div class="md:hidden">
        <button id="menu-toggle" class="focus:outline-none p-2 rounded hover:bg-gray-100 transition">
          <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" stroke-width="2"
               viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- 🔹 Search Bar Mobile (Below Logo) -->
    <div class="md:hidden pb-3">
      <div class="relative w-full">
        <input type="text" id="event-search-mobile" placeholder="Cari event..."
               class="w-full px-4 py-2 rounded border border-gray-300 bg-white text-gray-800 text-sm focus:ring-2 focus:ring-orange focus:border-orange outline-none transition"/>
        <button class="absolute right-2 top-1/2 -translate-y-1/2 bg-orange text-white p-1.5 rounded">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
               viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/>
            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
        </button>
      </div>
    </div>
  </div>

  <!-- 🔹 Mobile Menu Dropdown -->
  <div id="mobile-menu" class="hidden md:hidden px-4 pb-4 bg-white border-t border-gray-200 transition-all duration-300 ease-in-out">
    <a href="{{ url('/') }}" class="block py-2.5 text-gray-700 hover:text-orange font-medium transition text-sm border-b border-gray-100">
      Cara Pembelian
    </a>

    <!-- 🔹 Login / Register Mobile -->
    @if (Auth::check())
      <div class="mt-4 pt-3 border-t border-gray-200">
        <p class="text-sm font-semibold text-gray-900 mb-2">{{ Auth::user()->name }}</p>
        <a href="#"
           onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();"
           class="block text-center bg-orange hover:bg-orange/90 text-white font-semibold px-4 py-2 rounded shadow-sm transition">
          Logout
        </a>
        <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" class="hidden">
          @csrf
        </form>
      </div>
    @else
      <div class="mt-4 pt-3 border-t border-gray-200 space-y-2">
        <a href="{{ route('google.login') }}"
           class="block text-center bg-orange hover:bg-orange/90 text-white font-semibold px-4 py-2.5 rounded shadow-sm transition">
          Masuk
        </a>
        <a href="{{ route('google.login') }}"
           class="block text-center border-2 border-orange text-orange hover:bg-orange hover:text-white font-semibold px-4 py-2.5 rounded transition">
          Daftar
        </a>
      </div>
    @endif
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      // Mobile Menu Toggle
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

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
          if (!dropdown.contains(e.target) && !avatarBtn.contains(e.target)) {
            dropdown.classList.add('hidden');
          }
        });
      }
    });
  </script>
</header>