@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
<style>
  /* Clean Background */
  body {
    background-color: #f9fafb !important;
  }

  /* Container */
  .history-container {
    padding: 2rem 1rem;
  }

  /* Page Header */
  .page-header {
    margin-bottom: 2rem;
  }

  .page-title {
    color: #111827;
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
  }

  .page-subtitle {
    color: #6b7280;
    font-size: 0.95rem;
  }

  /* Empty State */
  .empty-state {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 3rem 2rem;
    text-align: center;
  }

  .empty-icon {
    font-size: 4rem;
    color: #d1d5db;
    margin-bottom: 1rem;
  }

  .empty-title {
    color: #374151;
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
  }

  .empty-text {
    color: #6b7280;
    font-size: 0.95rem;
  }

  /* Transaction Card */
  .transaction-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 1.25rem;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
    cursor: pointer;
  }

  .transaction-card:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    border-color: #fed7aa;
  }

  /* Card Header */
  .card-header-section {
    display: flex;
    justify-content: space-between;
    align-items: start;
    margin-bottom: 1rem;
    padding-bottom: 0.75rem;
    border-bottom: 1px solid #f3f4f6;
  }

  .event-info h3 {
    color: #111827;
    font-size: 1rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
  }

  .event-date {
    color: #6b7280;
    font-size: 0.85rem;
  }

  .event-date i {
    color: #f97316;
    margin-right: 0.25rem;
  }

  /* Status Badge */
  .status-badge {
    padding: 0.375rem 0.75rem;
    border-radius: 6px;
    font-size: 0.75rem;
    font-weight: 600;
    white-space: nowrap;
  }

  .status-paid {
    background: #d1fae5;
    color: #065f46;
  }

  .status-pending {
    background: #fef3c7;
    color: #92400e;
  }

  .status-failed {
    background: #fee2e2;
    color: #991b1b;
  }

  /* Card Body */
  .card-body-section {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 1rem;
    margin-bottom: 1rem;
  }

  .info-item {
    display: flex;
    flex-direction: column;
  }

  .info-label {
    color: #6b7280;
    font-size: 0.8rem;
    margin-bottom: 0.25rem;
  }

  .info-value {
    color: #111827;
    font-size: 0.95rem;
    font-weight: 600;
  }

  .price-value {
    color: #f97316;
    font-size: 1.1rem;
    font-weight: 700;
  }

  /* Card Footer */
  .card-footer-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 0.75rem;
    border-top: 1px solid #f3f4f6;
  }

  .transaction-id {
    color: #6b7280;
    font-size: 0.8rem;
  }

  .btn-detail {
    background: linear-gradient(to right, #f97316, #fb923c);
    color: white;
    border: none;
    padding: 0.5rem 1.25rem;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.875rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
  }

  .btn-detail:hover {
    background: linear-gradient(to right, #ea580c, #f97316);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(249, 115, 22, 0.3);
    color: white;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .page-title {
      font-size: 1.5rem;
    }

    .card-header-section {
      flex-direction: column;
      gap: 0.75rem;
    }

    .card-body-section {
      grid-template-columns: 1fr 1fr;
      gap: 0.75rem;
    }

    .card-footer-section {
      flex-direction: column;
      gap: 0.75rem;
      align-items: stretch;
    }

    .btn-detail {
      width: 100%;
      justify-content: center;
    }
  }

  /* Animation */
  .fade-in {
    animation: fadeIn 0.4s ease-in;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
</style>

<div class="container history-container">
  <!-- Page Header -->
  <div class="page-header">
    <h1 class="page-title">
      <i class="bi bi-clock-history me-2"></i>Riwayat Transaksi
    </h1>
    <p class="page-subtitle">Lihat semua pembelian tiket yang pernah Anda lakukan</p>
  </div>

  @if($transactions->isEmpty())
    <!-- Empty State -->
    <div class="empty-state fade-in">
      <div class="empty-icon">
        <i class="bi bi-inbox"></i>
      </div>
      <h3 class="empty-title">Belum Ada Transaksi</h3>
      <p class="empty-text">
        Anda belum melakukan pembelian tiket apapun.<br>
        Yuk mulai cari event favoritmu!
      </p>
      <a href="{{ url('/') }}" class="btn-detail mt-3">
        <i class="bi bi-search"></i>
        Cari Event
      </a>
    </div>
  @else
    <!-- Transaction List -->
    <div class="transaction-list">
      @foreach($transactions as $trx)
        <div class="transaction-card fade-in">
          <!-- Card Header -->
          <div class="card-header-section">
            <div class="event-info">
              <h3>{{ $trx->event_name ?? 'Event' }}</h3>
              <div class="event-date">
                <i class="bi bi-calendar-event-fill"></i>
                {{ \Carbon\Carbon::parse($trx->event_date ?? $trx->created_at)->translatedFormat('d F Y') }}
              </div>
            </div>
            <div>
              @if($trx->payment_status === 'paid')
                <span class="status-badge status-paid">
                  <i class="bi bi-check-circle-fill me-1"></i>Berhasil
                </span>
              @elseif($trx->payment_status === 'pending' || $trx->payment_status === 'unpaid')
                <span class="status-badge status-pending">
                  <i class="bi bi-clock-fill me-1"></i>Menunggu Pembayaran
                </span>
              @else
                <span class="status-badge status-failed">
                  <i class="bi bi-x-circle-fill me-1"></i>Gagal
                </span>
              @endif
            </div>
          </div>

          <!-- Card Body -->
          <div class="card-body-section">
            <div class="info-item">
              <span class="info-label">Total Pembayaran</span>
              <span class="price-value">Rp {{ number_format($trx->total_amount ?? 0, 0, ',', '.') }}</span>
            </div>
            <div class="info-item">
              <span class="info-label">Jumlah Tiket</span>
              <span class="info-value">{{ $trx->total_tickets ?? 1 }} Tiket</span>
            </div>
            <div class="info-item">
              <span class="info-label">Waktu Pembelian</span>
              <span class="info-value">{{ \Carbon\Carbon::parse($trx->created_at)->format('d M Y, H:i') }}</span>
            </div>
          </div>

          <!-- Card Footer -->
          <div class="card-footer-section">
            <div class="transaction-id">
              <i class="bi bi-hash"></i> ID: {{ $trx->id }}
            </div>
            <a href="{{ route('ticket.success', ['id' => $trx->id]) }}" class="btn-detail">
              <i class="bi bi-receipt"></i>
              Lihat Detail
            </a>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection