<header class="sticky top-0 z-50 bg-[#e67600]/95 backdrop-blur-md shadow-md w-full border-b border-orange-300">
  <div class="px-6 lg:px-16 xl:px-24 2xl:px-32">
    <div class="flex justify-between items-center h-16">
      
      <!-- 🔹 Logo -->
      <div class="flex items-center space-x-4">
        <a href="{{ url('/') }}" class="flex items-center space-x-2">
          <img src="{{ asset('logo.jpg') }}" alt="ConcertGo Logo" class="h-10 w-auto rounded-md shadow-sm">
          <span class="text-3xl md:text-4xl font-extrabold tracking-wide text-white">ConcertGo</span>
        </a>
      </div>

      <!-- 🔹 Menu Desktop -->
      <nav class="hidden md:flex items-center space-x-6 relative">
        <a href="#home" 
           class="nav-link relative text-white font-medium transition duration-300"
           data-target="home">
          Home
          <span class="indicator"></span>
        </a>
        <a href="#upcoming-events" 
           class="nav-link relative text-white font-medium transition duration-300"
           data-target="events">
          Events
          <span class="indicator"></span>
        </a>

        <!-- 🔹 Search Bar -->
        <div class="relative ml-4">
          <input type="text" id="event-search" placeholder="Search events..." 
            class="w-48 px-4 py-2 rounded-full border border-orange-200 bg-white text-gray-800 shadow-sm focus:ring-2 focus:ring-yellow-300 focus:border-yellow-300 outline-none text-sm transition"/>
          <svg class="w-5 h-5 absolute right-3 top-2.5 text-gray-500 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2"
            viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/>
            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
        </div>
      </nav>

      <!-- 🔹 Mobile Menu Button -->
      <div class="md:hidden">
        <button id="menu-toggle" class="focus:outline-none p-2 rounded-md hover:bg-orange-500/30 transition">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2"
               viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
      </div>
    </div>
  </div>

  <!-- 🔹 Mobile Menu -->
  <div id="mobile-menu" class="hidden md:hidden px-6 pb-4 bg-[#e67600]/95 border-t border-orange-300 transition-all duration-300 ease-in-out">
    <a href="#home" class="block py-2 font-medium nav-link text-white hover:text-yellow-200" data-target="home">Home</a>
    <a href="#upcoming-events" class="block py-2 font-medium nav-link text-white hover:text-yellow-200" data-target="events">Events</a>
    
    <!-- Search on Mobile -->
    <div class="mt-2 relative">
      <input type="text" id="event-search-mobile" placeholder="Search events..." 
        class="w-full px-4 py-2 rounded-full border border-orange-200 bg-white text-gray-800 shadow-sm focus:ring-2 focus:ring-yellow-300 focus:border-yellow-300 outline-none text-sm transition"/>
      <svg class="w-5 h-5 absolute right-3 top-2.5 text-gray-500 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2"
        viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="11" cy="11" r="8"/>
        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
      </svg>
    </div>

    <a href="{{ route('ticket.form') }}" 
       class="block text-center mt-3 bg-gradient-to-r from-orange-400 to-yellow-400 hover:from-orange-500 hover:to-yellow-500 text-gray-900 font-semibold px-5 py-2 rounded-full shadow-md transition-transform transform hover:scale-105">
      Get Tickets
    </a>
  </div>

  <style>
    /* 🔸 Efek highlight aktif */
    .nav-link.active {
      color: #fff;
      font-weight: 700;
    }
    .nav-link .indicator {
      position: absolute;
      left: 0;
      bottom: -6px;
      width: 0%;
      height: 3px;
      background-color: #fde047; /* kuning */
      border-radius: 9999px;
      transition: width 0.3s ease-in-out;
    }
    .nav-link.active .indicator {
      width: 100%;
    }
  </style>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const menuToggle = document.getElementById('menu-toggle');
      const menu = document.getElementById('mobile-menu');

      menuToggle.addEventListener('click', () => menu.classList.toggle('hidden'));

      // 🔍 Event Search
      const searchInputs = [document.getElementById('event-search'), document.getElementById('event-search-mobile')];
      const cards = document.querySelectorAll('.event-card');
      const sectionUpcoming = document.getElementById("upcoming-events");

      function filterEvents(value) {
        cards.forEach(card => {
          const title = card.querySelector('.event-title').textContent.toLowerCase();
          card.style.display = title.includes(value) ? '' : 'none';
        });
      }

      searchInputs.forEach(input => {
        if (!input) return;
        input.addEventListener('input', () => filterEvents(input.value.toLowerCase()));
        input.addEventListener('keydown', e => {
          if (e.key === 'Enter') {
            e.preventDefault();
            filterEvents(input.value.toLowerCase());
            sectionUpcoming?.scrollIntoView({ behavior: "smooth" });
          }
        });
      });

      // 🔸 Scroll Spy: Deteksi posisi scroll
      const navLinks = document.querySelectorAll('.nav-link');
      const sections = {
        home: document.getElementById('home'),
        events: document.getElementById('upcoming-events')
      };

      window.addEventListener('scroll', () => {
        let current = '';
        for (const key in sections) {
          const section = sections[key];
          if (section) {
            const sectionTop = section.offsetTop - 100;
            if (window.scrollY >= sectionTop) current = key;
          }
        }

        navLinks.forEach(link => {
          link.classList.remove('active');
          if (link.dataset.target === current) {
            link.classList.add('active');
          }
        });
      });
    });
  </script>
</header>
