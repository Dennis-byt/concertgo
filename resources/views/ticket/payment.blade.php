@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran')

@section('content')
<style>
  /* Clean Background */
  body {
    background-color: #f9fafb !important;
  }

  /* Container Max Width - Keep Original Size */
  .payment-container {
    max-width: 700px;
    margin: auto;
    padding: 2rem 1rem;
  }

  /* Main Card */
  .payment-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 4px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
  }

  /* Header */
  .payment-header {
    background: linear-gradient(135deg, #f97316 0%, #fb923c 100%);
    padding: 1.5rem;
    text-align: center;
    border-bottom: 3px solid #ea580c;
  }

  .payment-header h2 {
    color: #ffffff !important;
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0;
  }

  /* Card Body */
  .payment-body {
    padding: 1.5rem;
  }

  /* Info Box */
  .info-box {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 4px;
    padding: 0.875rem;
    transition: all 0.3s ease;
  }

  .info-box:hover {
    background: #fff7ed;
    border-color: #fed7aa;
  }

  .info-box-label {
    font-weight: 600;
    color: #374151;
    font-size: 0.875rem;
    margin-bottom: 0.25rem;
  }

  .info-box-label i {
    color: #f97316;
  }

  .info-box-value {
    color: #111827;
    font-size: 0.95rem;
  }

  /* Status Badge */
  .status-paid {
    color: #059669;
    font-weight: 600;
  }

  .status-unpaid {
    color: #f59e0b;
    font-weight: 600;
  }

  /* Section Title */
  .section-title {
    color: #111827;
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #f97316;
  }

  /* Ticket Item */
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
    border-color: #fed7aa;
  }

  .ticket-icon {
    background: linear-gradient(135deg, #f97316 0%, #fb923c 100%);
    color: white;
    width: 48px;
    height: 48px;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    font-size: 1.25rem;
  }

  .ticket-info-name {
    font-weight: 600;
    color: #111827;
    font-size: 0.95rem;
    margin-bottom: 0.25rem;
  }

  .ticket-info-phone {
    color: #6b7280;
    font-size: 0.85rem;
  }

  .ticket-info-phone i {
    color: #f97316;
  }

  .ticket-info-type {
  font-size: 0.85rem;
  color: #f97316;
  font-weight: 600;
}


  /* Summary Box */
  .summary-box {
    background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
    border: 1px solid #fed7aa;
    border-radius: 4px;
    padding: 1.25rem;
  }

  .summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.75rem;
    color: #374151;
    font-size: 0.95rem;
  }

  .summary-total {
    display: flex;
    justify-content: space-between;
    padding-top: 0.875rem;
    margin-top: 0.875rem;
    border-top: 2px solid #f97316;
    font-weight: 700;
    color: #111827;
    font-size: 1.1rem;
  }

  /* Alert */
  .alert {
    border-radius: 4px;
    border: none;
    font-size: 0.9rem;
  }

  .alert-danger {
    background: #fee2e2;
    color: #991b1b;
    border-left: 4px solid #dc2626;
  }

  /* Buttons */
  .btn-action-group {
    display: flex;
    justify-content: flex-end;
    gap: 0.75rem;
    margin-top: 1.5rem;
  }

  .btn-cancel {
    background: #6b7280;
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 4px;
    font-weight: 600;
    font-size: 0.95rem;
    transition: all 0.3s ease;
  }

  .btn-cancel:hover {
    background: #4b5563;
    color: white;
  }

  .btn-pay {
    background: linear-gradient(to right, #f97316, #fb923c);
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 4px;
    font-weight: 700;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(249, 115, 22, 0.3);
  }

  .btn-pay:hover {
    background: linear-gradient(to right, #ea580c, #f97316);
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(249, 115, 22, 0.4);
    color: white;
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

  /* Responsive */
  @media (max-width: 576px) {
    .payment-container {
      padding: 1rem 0.75rem;
    }

    .payment-body {
      padding: 1.25rem;
    }

    .btn-action-group {
      flex-direction: column;
      gap: 0.5rem;
    }

    .btn-cancel,
    .btn-pay {
      width: 100%;
    }
  }
</style>

@if($remainingSeconds > 0)
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const checkoutTime = new Date("{{ $transaction->checkout_time }}").getTime();
    const expiryMinutes = 15; // 1 menit sesuai pengaturan di Midtrans
    const expiryTime = checkoutTime + expiryMinutes * 60 * 1000;

    const timerElement = document.createElement("div");
    timerElement.style.backgroundColor = "#fff7ed";
    timerElement.style.borderBottom = "1px solid #fed7aa";
    timerElement.style.textAlign = "center";
    timerElement.style.padding = "10px";
    timerElement.style.fontWeight = "600";
    timerElement.style.color = "#92400e";
    timerElement.style.fontFamily = "sans-serif";
    timerElement.style.fontSize = "14px";
    timerElement.innerHTML =
      "Selesaikan pembayaran sebelum waktu habis: <span id='countdown'>00:00</span>";

    // ⬇️ ubah dari prepend ke after(nav)
const navbar = document.querySelector('nav');
if (navbar && navbar.parentElement) {
  navbar.parentElement.insertAdjacentElement('afterend', timerElement);
} else {
  document.body.prepend(timerElement);
}


    const countdownEl = document.getElementById("countdown");

    const timer = setInterval(() => {
      const now = new Date().getTime();
      const distance = expiryTime - now;

      if (distance <= 0) {
        clearInterval(timer);
        countdownEl.innerText = "00:00";
        window.location.href = "{{ route('ticket.failed', ['id' => $transaction->id]) }}";
        return;
      }

      const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
      const seconds = Math.floor((distance % (1000 * 60)) / 1000);

      countdownEl.innerText =
        String(minutes).padStart(2, "0") + ":" + String(seconds).padStart(2, "0");
    }, 1000);
  });
</script>
@endif


<div class="payment-container">
  <div class="payment-card fade-in">
    
    {{-- Header --}}
    <div class="payment-header">
      <h2>
        <i class="bi bi-credit-card-2-front me-2"></i>Konfirmasi Pembayaran
      </h2>
    </div>

    <div class="payment-body">
      {{-- Transaction Info --}}
      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <div class="info-box">
            <div class="info-box-label">
              <i class="bi bi-envelope-fill me-1"></i> Email
            </div>
            <div class="info-box-value">
              {{ $transaction->email ?? '-' }}
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="info-box">
            <div class="info-box-label">
              <i class="bi bi-credit-card-fill me-1"></i> Status
            </div>
            <div class="info-box-value">
              <span class="{{ $transaction->payment_status == 'paid' ? 'status-paid' : 'status-unpaid' }}">
                {{ ucfirst($transaction->payment_status ?? 'Belum diketahui') }}
              </span>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="info-box">
            <div class="info-box-label">
              <i class="bi bi-clock-fill me-1"></i> Waktu Checkout
            </div>
            <div class="info-box-value">
              {{ $transaction->checkout_time ?? '-' }}
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="info-box">
            <div class="info-box-label">
              <i class="bi bi-hash me-1"></i> ID Transaksi
            </div>
            <div class="info-box-value">
              #{{ $transaction->id ?? '-' }}
            </div>
          </div>
        </div>
      </div>

      {{-- Ticket List --}}
      <h5 class="section-title">
        <i class="bi bi-ticket-perforated-fill me-2"></i>Daftar Tiket
      </h5>
@forelse($details as $d)
  <div class="ticket-item">
    <div class="ticket-icon">
      <i class="bi bi-ticket-perforated"></i>
    </div>
    <div>
      <div class="ticket-info-name">
        {{ $d->name ?? 'Tanpa Nama' }}
      </div>
      <div class="ticket-info-phone mb-1">
        <i class="bi bi-telephone-fill me-1"></i>{{ $d->phone_number ?? '-' }}
      </div>
      <div class="ticket-info-type text-sm text-orange-600 fw-semibold">
        🎟️ {{ $d->ticket_name ?? 'Tiket Tidak Diketahui' }}
        <span class="text-gray-500 ms-1">(Rp{{ number_format($d->ticket_price ?? 0, 0, ',', '.') }})</span>
      </div>
    </div>
  </div>
@empty

        <p class="text-muted fst-italic small">Tidak ada data tiket ditemukan.</p>
      @endforelse

      {{-- Payment Summary --}}
      <h5 class="section-title mt-4">
        <i class="bi bi-receipt me-2"></i>Ringkasan Pembayaran
      </h5>
      <div class="summary-box">
        <div class="summary-row">
          <span>Harga per Tiket</span>
          <span class="fw-semibold">Rp{{ number_format($hargaTiket, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
          <span>Jumlah Tiket</span>
          <span class="fw-semibold">{{ count($details) }} Tiket</span>
        </div>
        <div class="summary-total">
          <span>Total Bayar</span>
          <span>Rp{{ number_format($totalBayar, 0, ',', '.') }}</span>
        </div>
      </div>

      {{-- Error Message --}}
      @if(isset($errorMessage))
        <div class="alert alert-danger mt-4 fade-in">
          <i class="bi bi-exclamation-triangle-fill me-2"></i>
          <strong>Info:</strong> {{ $errorMessage }}
        </div>
      @endif

      {{-- Action Buttons --}}
      @if($transaction->payment_status == 'unpaid')
      <div class="btn-action-group">
        <form action="{{ route('ticket.cancel', $transaction->id) }}" method="POST">
          @csrf
          <button type="submit" class="btn-cancel">
            <i class="bi bi-x-circle me-2"></i>Batalkan
          </button>
        </form>

        <button id="pay-button" type="button" class="btn-pay">
          <i class="bi bi-wallet2 me-2"></i>Bayar Sekarang
        </button>
      </div>
      @endif
    </div>
  </div>
</div>

{{-- Midtrans Snap.js --}}
@if(isset($snapToken))
<script type="text/javascript"
    src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}">
</script>

<script type="text/javascript">
document.getElementById('pay-button').onclick = function () {
    snap.pay('{{ $snapToken }}', {
        onSuccess: function(result){
            window.location.href = "{{ route('ticket.success', ['id' => $transaction->id]) }}";
        },
        onPending: function(result){
            alert('Menunggu pembayaran Anda.');
        },
        onError: function(result){
            window.location.href = "{{ route('ticket.failed', ['id' => $transaction->id]) }}";
        }
    });
};
</script>
@endif
@endsection