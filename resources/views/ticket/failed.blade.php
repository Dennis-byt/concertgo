@extends('layouts.app')

@section('title', 'Pembelian Gagal')

@section('content')
<style>
  /* Clean Background */
  body {
    background-color: #f9fafb !important;
  }

  /* Failed Container */
  .failed-container {
    min-height: calc(100vh - 80px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 1rem;
  }

  /* Failed Card */
  .failed-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 4px;
    padding: 2.5rem;
    width: 100%;
    max-width: 700px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
  }

  /* Failed Icon */
  .failed-icon-wrapper {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    width: 100px;
    height: 100px;
    border-radius: 50%;
    margin-bottom: 1.5rem;
    animation: shakeIn 0.6s ease-out;
  }

  .failed-icon {
    width: 56px;
    height: 56px;
    color: #dc2626;
  }

  /* Title */
  .failed-title {
    color: #dc2626;
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.75rem;
  }

  .failed-subtitle {
    color: #6b7280;
    font-size: 1rem;
    margin-bottom: 2rem;
  }

  /* Transaction Info Grid */
  .transaction-info {
    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
    border: 1px solid #fecaca;
    border-radius: 4px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    text-align: left;
  }

  .info-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.25rem;
    font-size: 0.9rem;
  }

  .info-item {
    padding: 0.75rem;
    background: #ffffff;
    border-radius: 4px;
    border: 1px solid #fee2e2;
  }

  .info-label {
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.25rem;
  }

  .info-value {
    color: #111827;
    font-size: 0.95rem;
  }

  .status-failed {
    color: #dc2626;
    font-weight: 700;
  }

  /* Message Box */
  .message-box {
    background: #ffffff;
    border: 2px solid #fee2e2;
    border-radius: 4px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
  }

  .message-text {
    color: #374151;
    font-size: 1rem;
    line-height: 1.7;
  }

  .message-text strong {
    color: #111827;
  }

  /* Help Box */
  .help-box {
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    border-left: 4px solid #3b82f6;
    border-radius: 4px;
    padding: 1.25rem;
    margin-bottom: 2rem;
    text-align: left;
  }

  .help-title {
    color: #1e40af;
    font-weight: 700;
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
  }

  .help-text {
    color: #1e3a8a;
    font-size: 0.9rem;
    line-height: 1.6;
  }

  .help-link {
    color: #1e40af;
    text-decoration: underline;
    font-weight: 600;
    transition: color 0.3s ease;
  }

  .help-link:hover {
    color: #1e3a8a;
  }

  /* Action Buttons */
  .action-buttons {
    display: flex;
    justify-content: center;
    gap: 1rem;
    flex-wrap: wrap;
  }

  .btn-retry {
    background: linear-gradient(to right, #f97316, #fb923c);
    color: white;
    border: none;
    padding: 0.875rem 2rem;
    border-radius: 4px;
    font-weight: 700;
    font-size: 1rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(249, 115, 22, 0.3);
  }

  .btn-retry:hover {
    background: linear-gradient(to right, #ea580c, #f97316);
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(249, 115, 22, 0.4);
    color: white;
  }

  .btn-home {
    background: #ffffff;
    color: #374151;
    border: 2px solid #d1d5db;
    padding: 0.875rem 2rem;
    border-radius: 4px;
    font-weight: 700;
    font-size: 1rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
  }

  .btn-home:hover {
    background: #f9fafb;
    border-color: #9ca3af;
    color: #111827;
  }

  /* Animations */
  @keyframes shakeIn {
    0% {
      opacity: 0;
      transform: scale(0.5) rotate(-10deg);
    }
    50% {
      transform: scale(1.05) rotate(5deg);
    }
    100% {
      opacity: 1;
      transform: scale(1) rotate(0deg);
    }
  }

  .fade-in {
    animation: fadeIn 0.6s ease-out;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* Responsive */
  @media (max-width: 768px) {
    .failed-card {
      padding: 2rem 1.5rem;
    }

    .failed-title {
      font-size: 1.75rem;
    }

    .failed-icon-wrapper {
      width: 80px;
      height: 80px;
    }

    .failed-icon {
      width: 48px;
      height: 48px;
    }

    .info-row {
      grid-template-columns: 1fr;
      gap: 0.75rem;
    }

    .action-buttons {
      flex-direction: column;
    }

    .btn-retry,
    .btn-home {
      width: 100%;
      justify-content: center;
    }
  }
</style>

<div class="failed-container">
  <div class="failed-card fade-in">

    <!-- Failed Icon -->
    <div class="failed-icon-wrapper">
      <svg xmlns="http://www.w3.org/2000/svg" class="failed-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </div>

    <!-- Title -->
    <h2 class="failed-title">
      Pembelian Gagal
    </h2>
    <p class="failed-subtitle">Transaksi Anda tidak dapat diproses</p>

    <!-- Transaction Info -->
    <div class="transaction-info">
      <div class="info-row">
        <div class="info-item">
          <div class="info-label">
            <i class="bi bi-envelope-fill me-1 text-red-600"></i> Email
          </div>
          <div class="info-value">{{ $transaction->email ?? '-' }}</div>
        </div>
        
        <div class="info-item">
          <div class="info-label">
            <i class="bi bi-credit-card-fill me-1 text-red-600"></i> Status Pembayaran
          </div>
          <div class="info-value">
            <span class="status-failed">
              {{ ucfirst($transaction->payment_status ?? 'Failed') }}
            </span>
          </div>
        </div>
        
        <div class="info-item">
          <div class="info-label">
            <i class="bi bi-clock-fill me-1 text-red-600"></i> Waktu Checkout
          </div>
          <div class="info-value">{{ $transaction->checkout_time ?? '-' }}</div>
        </div>
        
        <div class="info-item">
          <div class="info-label">
            <i class="bi bi-hash me-1 text-red-600"></i> ID Transaksi
          </div>
          <div class="info-value">#{{ $transaction->id ?? '-' }}</div>
        </div>
      </div>
    </div>

    <!-- Failed Message -->
    <div class="message-box">
      <p class="message-text">
        Maaf, transaksi Anda <strong>gagal diproses</strong>.<br>
        Silakan coba melakukan pembelian ulang atau hubungi admin untuk bantuan lebih lanjut.
      </p>
    </div>

    <!-- Help Notice -->
    <div class="help-box">
      <div class="help-title">
        <i class="bi bi-info-circle-fill me-2"></i>Butuh Bantuan?
      </div>
      <p class="help-text">
        Jika Anda mengalami kendala atau memiliki pertanyaan, silakan hubungi 
        <strong>customer service kami</strong> melalui 
        <a href="https://wa.me/6285230088828" target="_blank" class="help-link">
          <i class="bi bi-whatsapp me-1"></i>WhatsApp
        </a> 
        atau email di <strong>support@concertgo.com</strong>
      </p>
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
      {{-- <a href="{{ url('/form?event_id=' . ($transaction->event_id ?? 1)) }}" class="btn-retry">
        <i class="bi bi-arrow-clockwise"></i>
        Coba Lagi
      </a> --}}
      <a href="{{ url('/') }}" class="btn-home">
        <i class="bi bi-house-fill"></i>
        Kembali ke Beranda
      </a>
    </div>

  </div>
</div>
@endsection