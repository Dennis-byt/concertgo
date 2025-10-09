@extends('layouts.app')

@section('title', 'Detail Event')

@section('content')
<style>
    /* Tema tab oranye */
    .nav-tabs .nav-link {
        color: #ff8800;
        background-color: transparent;
        border: none;
        transition: all 0.3s ease;
    }

    .nav-tabs .nav-link.active {
        color: #fff;
        background-color: #ff8800;
        border-radius: 30px;
        padding: 6px 18px;
    }

    .nav-tabs .nav-link:hover {
        color: #fff;
        background-color: #ff8800;
    }

    .tab-content {
        background-color: #fff;
        border: 1px solid #f1f1f1;
        border-radius: 12px;
        padding: 1.5rem;
        margin-top: 10px;
        box-shadow: 0 0 10px rgba(255, 136, 0, 0.15);
    }

    .tab-content p {
        color: #ff8800;
        font-size: 1rem;
        line-height: 1.6;
    }

    .text-orange {
        color: #ff8800 !important;
    }

    .btn-orange-pill {
        background-color: #ff8800;
        color: #fff;
        border-radius: 50px;
        transition: all 0.3s ease;
    }

    .btn-orange-pill:hover {
        background-color: #e67600;
        color: #fff;
    }

    .card {
        background-color: #fff !important;
        color: #ff8800 !important;
        border: none;
    }

    .logo-gradient {
        background: linear-gradient(90deg, #ff8800, #ffb347);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .border-secondary {
        border-color: #ff8800 !important;
    }

    /* Poster dengan blurred background */
    .poster-card {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        max-height: 400px;
        margin-bottom: 1.5rem;
        background-color: #fdf0e0;
    }

    .poster-bg-blur {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: blur(20px) brightness(0.6);
        transform: scale(1.2);
    }

    .event-poster {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        max-height: 380px;
        width: auto;
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        object-fit: contain;
    }

    @media (max-width: 992px) {
        .poster-card {
            max-height: 300px;
        }
        .event-poster {
            max-height: 260px;
        }
    }

    @media (max-width: 576px) {
        .poster-card {
            max-height: 220px;
        }
        .event-poster {
            max-height: 180px;
        }
    }
</style>

<div class="px-3 px-md-5 py-4">
    <div class="row g-4">

        {{-- 🔹 Kiri: Poster + Deskripsi/Line Up --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4">
                
                {{-- Poster dengan blurred background --}}
                @if($event->poster)
                <div class="poster-card">
                    <img src="{{ asset($event->poster) }}" 
                         alt="Background {{ $event->title }}" 
                         class="poster-bg-blur">
                    <img src="{{ asset($event->poster) }}" 
                         alt="Poster {{ $event->title }}" 
                         class="event-poster">
                </div>
                @endif

                <div class="card-body p-4">
                    
                    {{-- Judul --}}
                    <h1 class="h3 fw-bold mb-3 logo-gradient">{{ $event->title }}</h1>

                    {{-- Info singkat --}}
                    <ul class="list-unstyled small mb-4 text-orange fw-semibold">
                        <li class="mb-2 d-flex align-items-center">
                            <i class="bi bi-calendar-event me-2 text-orange"></i>
                            {{ \Carbon\Carbon::parse($event->date)->translatedFormat('d F Y') }}
                        </li>
                        <li class="mb-2 d-flex align-items-center">
                            <i class="bi bi-geo-alt me-2 text-orange"></i>
                            {{ $event->location }}
                        </li>
                    </ul>

                    {{-- Tabs Deskripsi & Line Up --}}
                    <ul class="nav nav-tabs border-0 mb-3" id="eventTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" 
                                    id="desc-tab" 
                                    data-bs-toggle="tab" 
                                    data-bs-target="#desc" 
                                    type="button" 
                                    role="tab">
                                <i class="bi bi-file-text me-1"></i> Deskripsi
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" 
                                    id="lineup-tab" 
                                    data-bs-toggle="tab" 
                                    data-bs-target="#lineup" 
                                    type="button" 
                                    role="tab">
                                <i class="bi bi-music-note-list me-1"></i> Line Up
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        {{-- Deskripsi --}}
                        <div class="tab-pane fade show active" id="desc" role="tabpanel">
                            <p class="lh-lg">
                                {{ $event->description ?? 'Deskripsi belum tersedia.' }}
                            </p>
                        </div>

                        {{-- Line Up --}}
                        <div class="tab-pane fade" id="lineup" role="tabpanel">
                            <p class="lh-lg text-uppercase">
                                {{ $event->lineup ?? 'Line up akan diumumkan segera.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 🔸 Kanan: Informasi Event --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-lg rounded-4 mb-4">
                <div class="card-body p-4">
                    
                    <h5 class="fw-bold mb-3 text-uppercase text-orange border-bottom border-secondary pb-2">
                        Informasi Event
                    </h5>
                    
                    <ul class="list-unstyled mb-4 small text-orange">
                        <li class="mb-2"><strong>Instagram:</strong> 
                            @if(!empty($event->instagram))
                                <a href="https://instagram.com/{{ ltrim($event->instagram, '@') }}" 
                                   target="_blank" 
                                   class="text-decoration-none d-flex align-items-center gap-2 mt-1">
                                    <i class="bi bi-instagram text-orange"></i>
                                    <span class="text-orange">{{ $event->instagram }}</span>
                                </a>
                            @else
                                <span>-</span>
                            @endif
                        </li>
                    </ul>

                    <div class="border-top border-secondary pt-3">
                        <p class="mb-1">Harga tiket</p>
                        <h4 class="fw-bold text-orange mb-4">
                            Rp{{ number_format($minPrice ?? 0, 0, ',', '.') }}
                            @if($minPrice != $maxPrice)
                                - Rp{{ number_format($maxPrice ?? 0, 0, ',', '.') }}
                            @endif
                        </h4>

                        {{-- Tombol aksi --}}
                        <div class="d-grid gap-2">
                            <a href="{{ route('ticket.form', ['event_id' => $event->id]) }}" 
                               class="btn btn-orange-pill btn-lg fw-semibold shadow-sm">
                                <i class="bi bi-ticket-perforated"></i> Beli Tiket
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
