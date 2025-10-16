@extends('layouts.app')

@section('title', 'Detail Event')

@section('content')
<style>
    /* Clean white background */
    body {
        background-color: #f9fafb !important;
    }

    /* Tab Navigation - Orange Theme */
    .nav-tabs {
        border-bottom: 2px solid #f3f4f6;
    }

    .nav-tabs .nav-link {
        color: #6b7280;
        background-color: transparent;
        border: none;
        font-weight: 500;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
        border-bottom: 3px solid transparent;
    }

    .nav-tabs .nav-link.active {
        color: #f97316;
        background-color: transparent;
        border-bottom: 3px solid #f97316;
    }

    .nav-tabs .nav-link:hover {
        color: #f97316;
        border-bottom: 3px solid #fed7aa;
    }

    .tab-content {
        background-color: #ffffff;
        padding: 1.5rem 0;
    }

    .tab-content p {
        color: #374151;
        font-size: 0.95rem;
        line-height: 1.7;
    }

    /* Event Card */
    .event-detail-card {
        background: #ffffff;
        border-radius: 4px;
        border: 1px solid #e5e7eb;
        overflow: hidden;
    }

    /* Poster Section - Landscape Style */
    .poster-container {
        position: relative;
        width: 100%;
        height: 400px;
        background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
        overflow: hidden;
    }

    .poster-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Info Box */
    .info-box {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 4px;
        padding: 1.5rem;
    }

    .info-box h5 {
        color: #111827;
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #f97316;
    }

    .info-item {
        display: flex;
        align-items: start;
        gap: 0.75rem;
        padding: 0.75rem 0;
        color: #374151;
        font-size: 0.9rem;
    }

    .info-item i {
        color: #f97316;
        font-size: 1.1rem;
        margin-top: 2px;
    }

    .info-item strong {
        color: #111827;
        font-weight: 600;
        min-width: 80px;
    }

    /* Price Section */
    .price-section {
        background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
        border-radius: 4px;
        padding: 1.25rem;
        margin-top: 1rem;
    }

    .price-label {
        color: #6b7280;
        font-size: 0.85rem;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }

    .price-value {
        color: #111827;
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    /* Button */
    .btn-buy-ticket {
        background: linear-gradient(to right, #f97316, #fb923c);
        color: white;
        border: none;
        border-radius: 4px;
        padding: 0.875rem 1.5rem;
        font-weight: 600;
        font-size: 1rem;
        width: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(249, 115, 22, 0.2);
    }

    .btn-buy-ticket:hover {
        background: linear-gradient(to right, #ea580c, #f97316);
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(249, 115, 22, 0.3);
        color: white;
    }

    .btn-buy-ticket i {
        margin-right: 0.5rem;
    }

    /* Event Title */
    .event-title {
        color: #111827;
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 1rem;
        line-height: 1.3;
    }

    /* Badge */
    .event-badge {
        display: inline-block;
        background: #fef3c7;
        color: #92400e;
        padding: 0.25rem 0.75rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    /* Instagram Link */
    .instagram-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: #f97316;
        text-decoration: none;
        padding: 0.5rem 1rem;
        background: #fff7ed;
        border-radius: 4px;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .instagram-link:hover {
        background: #ffedd5;
        color: #ea580c;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .poster-container {
            height: 300px;
        }
        
        .event-title {
            font-size: 1.5rem;
        }
        
        .price-value {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 576px) {
        .poster-container {
            height: 250px;
        }
        
        .event-title {
            font-size: 1.25rem;
        }
        
        .nav-tabs .nav-link {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
    }
</style>

<div class="px-4 lg:px-8 xl:px-16 2xl:px-24 py-6">
    <div class="row g-4">

        {{-- 🔹 Left Column: Poster + Description/Lineup --}}
        <div class="col-lg-8">
            <div class="event-detail-card shadow-sm">
                
                {{-- Poster --}}
                @if($event->poster)
                <div class="poster-container">
                    <img src="{{ asset($event->poster) }}" 
                         alt="Poster {{ $event->title }}">
                </div>
                @endif

                <div class="p-4">
                    
                    {{-- Title & Date --}}
                    <div class="event-badge">
                        <i class="bi bi-calendar-event"></i>
                        {{ \Carbon\Carbon::parse($event->date)->translatedFormat('d F Y') }}
                    </div>
                    
                    <h1 class="event-title">{{ $event->title }}</h1>

                    <div class="info-item mb-3">
                        <i class="bi bi-geo-alt-fill"></i>
                        <span>{{ $event->location }}</span>
                    </div>

                    {{-- Tabs --}}
                    <ul class="nav nav-tabs mt-4 mb-0" id="eventTab" role="tablist">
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
                        {{-- Description --}}
                        <div class="tab-pane fade show active" id="desc" role="tabpanel">
                            <p>
                                {{ $event->description ?? 'Deskripsi belum tersedia.' }}
                            </p>
                        </div>

                        {{-- Lineup --}}
                        <div class="tab-pane fade" id="lineup" role="tabpanel">
                            <p class="text-uppercase">
                                {{ $event->lineup ?? 'Line up akan diumumkan segera.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 🔸 Right Column: Event Info & Purchase --}}
        <div class="col-lg-4">
            <div class="info-box shadow-sm sticky-top" style="top: 100px; z-index: 40;">
                
                <h5>Informasi Event</h5>
                
                {{-- Instagram --}}
                @if(!empty($event->instagram))
                <div class="mb-3">
                    <a href="https://instagram.com/{{ ltrim($event->instagram, '@') }}" 
                       target="_blank" 
                       class="instagram-link">
                        <i class="bi bi-instagram"></i>
                        <span>{{ $event->instagram }}</span>
                    </a>
                </div>
                @endif

                {{-- Date & Location Info --}}
                <div class="info-item">
                    <i class="bi bi-calendar-event"></i>
                    <div>
                        <strong>Tanggal:</strong><br>
                        {{ \Carbon\Carbon::parse($event->date)->translatedFormat('l, d F Y') }}
                    </div>
                </div>

                <div class="info-item border-bottom">
                    <i class="bi bi-geo-alt-fill"></i>
                    <div>
                        <strong>Lokasi:</strong><br>
                        {{ $event->location }}
                    </div>
                </div>

                {{-- Price Section --}}
                <div class="price-section">
                    <p class="price-label">Harga Tiket</p>
                    <div class="price-value">
                        Rp{{ number_format($minPrice ?? 0, 0, ',', '.') }}
                        @if($minPrice != $maxPrice)
                            <span style="font-size: 1.2rem; color: #6b7280;">
                                - Rp{{ number_format($maxPrice ?? 0, 0, ',', '.') }}
                            </span>
                        @endif
                    </div>

                    <a href="{{ route('ticket.form', ['event_id' => $event->id]) }}" 
                       class="btn btn-buy-ticket">
                        <i class="bi bi-ticket-perforated-fill"></i>
                        Beli Tiket Sekarang
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection