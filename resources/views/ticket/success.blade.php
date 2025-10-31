@extends('layouts.app')

@section('title', 'Pembelian Sukses')

@section('content')
<style>
  /* Clean Background */
  body {
    background-color: #f9fafb !important;
  }

  /* Success Container */
  .success-container {
    min-height: calc(100vh - 80px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 1rem;
  }

  /* Success Card */
  .success-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 4px;
    padding: 2.5rem;
    width: 100%;
    max-width: 700px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
  }

  /* Success Icon */
  .success-icon-wrapper {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
    width: 100px;
    height: 100px;
    border-radius: 50%;
    margin-bottom: 1.5rem;
    animation: bounceIn 0.6s ease-out;
  }

  .success-icon {
    width: 56px;
    height: 56px;
    color: #059669;
  }

  /* Title */
  .success-title {
    color: #059669;
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.75rem;
  }

  .success-subtitle {
    color: #6b7280;
    font-size: 1rem;
    margin-bottom: 2rem;
  }

  /* Transaction Info Grid */
  .transaction-info {
    background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
    border: 1px solid #bbf7d0;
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
    border: 1px solid #d1fae5;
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

  .status-paid {
    color: #059669;
    font-weight: 700;
  }

  .status-pending {
    color: #f59e0b;
    font-weight: 700;
  }

  /* Message Box */
  .message-box {
    background: #ffffff;
    border: 2px solid #d1fae5;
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

  .message-highlight {
    color: #059669;
    font-weight: 700;
  }

  /* Warning Box */
  .warning-box {
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    border-left: 4px solid #f59e0b;
    border-radius: 4px;
    padding: 1.25rem;
    margin-bottom: 2rem;
    text-align: left;
  }

  .warning-title {
    color: #92400e;
    font-weight: 700;
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
  }

  .warning-text {
    color: #78350f;
    font-size: 0.9rem;
    line-height: 1.6;
  }

  .warning-text strong {
    font-weight: 700;
  }

  .warning-link {
    color: #92400e;
    text-decoration: underline;
    font-weight: 600;
    transition: color 0.3s ease;
  }

  .warning-link:hover {
    color: #78350f;
  }

  /* Done Button */
  .btn-done {
    background: linear-gradient(to right, #059669, #10b981);
    color: white;
    border: none;
    padding: 0.875rem 2.5rem;
    border-radius: 4px;
    font-weight: 700;
    font-size: 1rem;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(5, 150, 105, 0.3);
  }

  .btn-done:hover {
    background: linear-gradient(to right, #047857, #059669);
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(5, 150, 105, 0.4);
    color: white;
  }

  /* Ticket and Summary Additions */
  .section-title {
    color: #111827;
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #10b981;
    text-align: left;
  }

  .ticket-item {
    display: flex;
    align-items: center;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 4px;
    padding: 1rem;
    margin-bottom: 0.75rem;
    transition: all 0.3s ease;
  }

  .ticket-item:hover {
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
    border-color: #bbf7d0;
  }

  .ticket-icon {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    width: 44px;
    height: 44px;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
  }

  .ticket-name {
    font-weight: 600;
    color: #111827;
  }

  .ticket-phone {
    color: #6b7280;
    font-size: 0.85rem;
  }

  .summary-box {
    background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
    border: 1px solid #a7f3d0;
    border-radius: 4px;
    padding: 1.25rem;
    text-align: left;
    margin-bottom: 2rem;
  }

  .summary-row {
    display: flex;
    justify-content: space-between;
    color: #374151;
    font-size: 0.95rem;
    margin-bottom: 0.75rem;
  }

  .summary-total {
    display: flex;
    justify-content: space-between;
    font-weight: 700;
    color: #111827;
    border-top: 2px solid #10b981;
    padding-top: 0.75rem;
  }

  /* Animations */
  @keyframes bounceIn {
    0% {opacity: 0; transform: scale(0.5);}
    60% {opacity: 1; transform: scale(1.1);}
    100% {transform: scale(1);}
  }

  .fade-in {
    animation: fadeIn 0.6s ease-out;
  }

  @keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
  }

  /* Responsive */
  @media (max-width: 768px) {
    .success-card { padding: 2rem 1.5rem; }
    .success-title { font-size: 1.75rem; }
    .success-icon-wrapper { width: 80px; height: 80px; }
    .success-icon { width: 48px; height: 48px; }
    .info-row { grid-template-columns: 1fr; gap: 0.75rem; }
    .btn-done { width: 100%; }
  }
</style>

<div class="success-container">
  <div class="success-card fade-in">

    <!-- Success Icon -->
    <div class="success-icon-wrapper">
      <svg xmlns="http://www.w3.org/2000/svg" class="success-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
      </svg>
    </div>

    <!-- Title -->
    <h2 class="success-title">
      Pembelian Berhasil!
    </h2>
    <p class="success-subtitle">Detail transaksi Anda telah tercatat di sistem kami</p>

    <!-- Transaction Info -->
    <div class="transaction-info">
      <div class="info-row">
        <div class="info-item">
          <div class="info-label">
            <i class="bi bi-envelope-fill me-1 text-green-600"></i> Email
          </div>
          <div class="info-value">{{ $transaction->email ?? '-' }}</div>
        </div>
        
        <div class="info-item">
          <div class="info-label">
            <i class="bi bi-credit-card-fill me-1 text-green-600"></i> Status Pembayaran
          </div>
          <div class="info-value">
            <span class="{{ $transaction->payment_status == 'paid' ? 'status-paid' : 'status-pending' }}">
              {{ ucfirst($transaction->payment_status ?? '-') }}
            </span>
          </div>
        </div>
        
        <div class="info-item">
          <div class="info-label">
            <i class="bi bi-clock-fill me-1 text-green-600"></i> Waktu Checkout
          </div>
          <div class="info-value">{{ $transaction->checkout_time ?? '-' }}</div>
        </div>
        
        <div class="info-item">
          <div class="info-label">
            <i class="bi bi-hash me-1 text-green-600"></i> ID Transaksi
          </div>
          <div class="info-value">#{{ $transaction->id ?? '-' }}</div>
        </div>
      </div>
    </div>

    <!-- 🔹 Tambahan Baru: Detail Tiket -->
    <h5 class="section-title"><i class="bi bi-ticket-perforated-fill me-2"></i>Detail Tiket</h5>
    @forelse($details as $d)
      <div class="ticket-item">
        <div class="ticket-icon"><i class="bi bi-ticket-perforated"></i></div>
        <div>
          <div class="ticket-name">{{ $d->ticket_name ?? 'Tiket Tanpa Nama' }}</div>
          <div class="ticket-phone"><i class="bi bi-telephone-fill me-1"></i>{{ $d->phone_number ?? '-' }}</div>
        </div>
      </div>
    @empty
      <p class="text-muted small fst-italic">Tidak ada data tiket ditemukan.</p>
    @endforelse

    <!-- 🔹 Tambahan Baru: Ringkasan Pembayaran -->
    <h5 class="section-title"><i class="bi bi-receipt me-2"></i>Ringkasan Pembayaran</h5>
    <div class="summary-box">
      <div class="summary-row">
        <span>Harga per Tiket</span>
        <span>Rp{{ number_format($hargaTiket ?? 0, 0, ',', '.') }}</span>
      </div>
      <div class="summary-row">
        <span>Jumlah Tiket</span>
        <span>{{ count($details) }} Tiket</span>
      </div>
      <div class="summary-total">
        <span>Total Bayar</span>
        <span>Rp{{ number_format($totalBayar ?? 0, 0, ',', '.') }}</span>
      </div>
    </div>

    <!-- Success Message -->
    <div class="message-box">
      <p class="message-text">
        Terima kasih telah memesan tiket!<br>
        Anda akan menerima <strong>E-Ticket</strong> melalui email 
        <span class="message-highlight">setelah pembayaran terverifikasi</span>.
      </p>
    </div>

    <!-- Warning Notice -->
    <div class="warning-box">
      <div class="warning-title">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>Catatan Penting
      </div>
      <p class="warning-text">
        Jika dalam waktu <strong>24 jam</strong> email berisi E-Ticket belum Anda terima, 
        silakan hubungi <strong>kontak person kami</strong> di 
        <a href="https://wa.me/6285230088828" target="_blank" class="warning-link">
          <i class="bi bi-whatsapp me-1"></i>+62 852-3008-8828
        </a>
      </p>
    </div>

    <!-- Done Button -->
    <div>
      <a href="{{ url('/') }}" class="btn-done">
        <i class="bi bi-house-fill me-2"></i>Kembali ke Beranda
      </a>
    </div>

  </div>
</div>
@endsection
