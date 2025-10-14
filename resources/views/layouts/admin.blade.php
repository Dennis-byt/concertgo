<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'ConcertGo')</title>
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
</head>
<body class="bg-gray-100 font-[Inter,sans-serif] min-h-screen text-gray-800">

    {{-- Header --}}
    <header class="bg-white border-b border-gray-200 shadow-sm px-6 py-3 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.jpg') }}" alt="ConcertGo Logo" class="w-16 h-auto object-contain">
            <h1 class="text-2xl font-bold text-gray-900">ConcertGo</h1>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-semibold text-sm transition-colors duration-200 shadow-sm">
                Logout
            </button>
        </form>
    </header>

    {{-- Navbar --}}
    <nav class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-50">
        <ul class="flex justify-center gap-8 px-6 py-3">
            <li>
                <a href="{{ route('admin.dashboard') }}" 
                   class="text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors duration-200 @if(request()->routeIs('admin.dashboard')) border-b-2 border-blue-600 text-blue-600 pb-1 @endif">
                    Dashboard
                </a>
            </li>
                <li>
                <a href="{{ route('admin.event.index') }}" 
                   class="text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors duration-200 @if(request()->routeIs('admin.event.index')) border-b-2 border-blue-600 text-blue-600 pb-1 @endif">
                    Kelola Event
                </a>
            </li>
                <li>
                <a href="{{ route('admin.transaksi') }}" 
                class="{{ request()->routeIs('admin.transaksi') ? 'active' : '' }}">
                    Transaksi
                </a>
            </li>
            {{-- <li>
                <a href="{{ route('admin.absensi') }}" 
                   class="text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors duration-200 @if(request()->routeIs('admin.absensi')) border-b-2 border-blue-600 text-blue-600 pb-1 @endif">
                    Absensi
                </a>
            </li> --}}
        </ul>
    </nav>

    {{-- Content --}}
    <main class="container mx-auto px-6 py-6">
        @yield('content')
    </main>

    @yield('scripts')

</body>
</html>
    