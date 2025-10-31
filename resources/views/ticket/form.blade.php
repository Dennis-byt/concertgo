@php
use Illuminate\Support\Facades\Auth;
@endphp
@extends('layouts.app')

@section('title', 'Pembelian Tiket')

@section('content')
<style>
  /* Clean Background */
  body {
    background-color: #f9fafb !important;
  }

  /* Floating Alert */
  #page-alert {
    position: fixed;
    top: 80px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 9999;
    min-width: 350px;
    max-width: 500px;
    opacity: 0;
    transition: all 0.4s ease;
  }
  
  #page-alert.show {
    opacity: 1;
    top: 90px;
  }

  /* Card Styles */
  .ticket-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 4px;
    overflow: hidden;
  }

  .ticket-card-header {
    background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
    padding: 1rem 1.25rem;
    font-weight: 600;
    font-size: 1.1rem;
    color: #111827;
    border-bottom: 2px solid #f97316;
  }

  .ticket-card-body {
    padding: 1.25rem;
  }

  /* Event Poster Card */
  .event-poster-card img {
    height: 280px;
    object-fit: cover;
    border-radius: 4px 4px 0 0;
  }

  .event-info {
    color: #374151;
    font-size: 0.9rem;
  }

  .event-info i {
    color: #f97316;
  }

  .event-title {
    color: #111827;
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 0.75rem;
  }

  /* Ticket Category Item */
  .ticket-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 0;
    border-bottom: 1px solid #e5e7eb;
  }

  .ticket-item:last-child {
    border-bottom: none;
  }

  .ticket-name {
    font-weight: 600;
    color: #111827;
    font-size: 1rem;
  }

  .ticket-price {
    color: #6b7280;
    font-size: 0.9rem;
  }

  /* Button Controls */
  .btn-add-ticket {
    background: linear-gradient(to right, #f97316, #fb923c);
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 4px;
    font-weight: 600;
    font-size: 0.875rem;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(249, 115, 22, 0.2);
  }

  .btn-add-ticket:hover {
    background: linear-gradient(to right, #ea580c, #f97316);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(249, 115, 22, 0.3);
    color: white;
  }

  .btn-ticket-control {
    background: #f97316;
    color: white;
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    font-size: 0.875rem;
  }

  .btn-ticket-control:hover {
    background: #ea580c;
    transform: scale(1.05);
  }

  .ticket-qty-display {
    font-weight: 700;
    color: #111827;
    font-size: 1.1rem;
    min-width: 40px;
    text-align: center;
  }

  /* Badge */
  .badge-sold {
    background: #dc2626;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 4px;
    font-weight: 600;
    font-size: 0.875rem;
  }

  /* Order Summary */
  .order-summary {
    background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
    padding: 1rem 1.25rem;
    border-radius: 4px;
    margin-bottom: 1rem;
  }

  .order-summary-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.5rem;
    color: #374151;
    font-size: 0.95rem;
  }

  .order-summary-total {
    display: flex;
    justify-content: space-between;
    padding-top: 0.75rem;
    margin-top: 0.75rem;
    border-top: 2px solid #f97316;
    font-weight: 700;
    color: #111827;
    font-size: 1.1rem;
  }

  /* Form Styling */
  .form-label {
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
  }

  .form-control {
    border: 1px solid #d1d5db;
    border-radius: 4px;
    padding: 0.625rem 1rem;
    color: #111827;
    font-size: 0.95rem;
  }

  .form-control:focus {
    border-color: #f97316;
    box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
  }

  .form-hint {
    color: #6b7280;
    font-size: 0.8rem;
    margin-top: 0.25rem;
  }

  /* Visitor Entry */
  .visitor-entry {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 4px;
    padding: 1.25rem;
    margin-bottom: 1rem;
    position: relative;
    transition: all 0.3s ease;
  }

  .visitor-entry:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
  }

  .visitor-number {
    font-weight: 700;
    color: #111827;
    font-size: 1rem;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #f97316;
  }

  .btn-remove-visitor {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: #dc2626;
    color: white;
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    font-size: 0.875rem;
  }

  .btn-remove-visitor:hover {
    background: #b91c1c;
    transform: scale(1.1);
  }

  /* Checkout Button */
  .btn-checkout {
    background: linear-gradient(to right, #f97316, #fb923c);
    color: white;
    border: none;
    padding: 0.875rem 2rem;
    border-radius: 4px;
    font-weight: 700;
    font-size: 1rem;
    width: 100%;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(249, 115, 22, 0.3);
  }

  .btn-checkout:hover:not(:disabled) {
    background: linear-gradient(to right, #ea580c, #f97316);
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(249, 115, 22, 0.4);
    color: white;
  }

  .btn-checkout:disabled {
    opacity: 0.5;
    cursor: not-allowed;
  }

  /* Google Login Button */
  .btn-google-login {
    background: white;
    border: 2px solid #f97316;
    color: #f97316;
    padding: 0.625rem 1rem;
    border-radius: 4px;
    font-weight: 600;
    font-size: 0.95rem;
    width: 100%;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
  }

  .btn-google-login:hover {
    background: #f97316;
    color: white;
  }

  /* Alert Styles */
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

  .alert-warning {
    background: #fef3c7;
    color: #92400e;
    border-left: 4px solid #f59e0b;
  }

  /* Animation */
  .fade-in {
    animation: fadeIn 0.3s ease-in;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(-10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* Responsive */
  @media (max-width: 992px) {
    .event-poster-card img {
      height: 240px;
    }

    .event-title {
      font-size: 1.15rem;
    }
  }
</style>

<div class="px-4 lg:px-8 xl:px-16 2xl:px-24 py-6">
  <div class="container py-4">

    <!-- 🔹 Floating Alert -->
    <div id="page-alert" class="alert alert-danger d-flex align-items-center gap-2 shadow-lg" role="alert">
      <i class="bi bi-exclamation-triangle-fill fs-5"></i>
      <span id="page-alert-text"></span>
    </div>

    <div class="row g-4">
      <!-- Left Column: Event Poster & Ticket Categories -->
      <div class="col-lg-5">
        <!-- Event Poster -->
        <div class="ticket-card shadow-sm mb-3 event-poster-card">
          <img src="{{ asset($event->poster) }}" alt="Poster Event">
          <div class="ticket-card-body">
            <h4 class="event-title">{{ $event->title }}</h4>
            <p class="event-info mb-2">
              <i class="bi bi-geo-alt-fill me-1"></i> {{ $event->location }}
            </p>
            <p class="event-info mb-3">
              <i class="bi bi-calendar-event-fill me-1"></i> {{ \Carbon\Carbon::parse($event->date)->translatedFormat('d F Y') }}
            </p>
            <p class="text-muted small mb-0">{{ $event->description }}</p>
          </div>
        </div>

        <!-- Ticket Categories -->
        <div class="ticket-card shadow-sm">
          <div class="ticket-card-header">
            <i class="bi bi-ticket-perforated-fill me-2"></i>Kategori Tiket
          </div>
          <div class="ticket-card-body">
            @foreach ($tickets as $ticket)
            <div class="ticket-item">
              <div>
                <div class="ticket-name">{{ $ticket->name }}</div>
                <div class="ticket-price">Rp {{ number_format($ticket->price, 0, ',', '.') }}</div>
              </div>
              <div class="ticket-control" id="ticket-control-{{ $ticket->id }}" data-price="{{ $ticket->price }}" data-stock="{{ $ticket->stock }}">
                @if ($ticket->stock > 0)
                  <button type="button" class="btn-add-ticket" onclick="addTicket({{ $ticket->id }}, {{ $ticket->price }}, {{ $ticket->stock }})">
                    <i class="bi bi-plus-lg me-1"></i>Tambah
                  </button>
                @else
                  <span class="badge-sold">SOLD OUT</span>
                @endif
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>

      <!-- Right Column: Order Summary & Form -->
      <div class="col-lg-7">
        <!-- Order Summary -->
        <div class="ticket-card shadow-sm mb-3">
          <div class="ticket-card-header">
            <i class="bi bi-receipt me-2"></i>Ringkasan Pesanan
          </div>
          <div class="ticket-card-body">
            <div class="order-summary">
              <div class="order-summary-item">
                <span>Jumlah Tiket</span>
                <span class="fw-semibold"><span id="ticket-count">0</span> Tiket</span>
              </div>
              <div class="order-summary-total">
                <span>Total Bayar</span>
                <span>Rp <span id="total-final">0</span></span>
              </div>
            </div>
          </div>
        </div>

        <!-- Purchase Form -->
        <div class="ticket-card shadow-sm">
          <div class="ticket-card-header">
            <i class="bi bi-person-fill me-2"></i>Data Pemesanan
          </div>
          <div class="ticket-card-body">
            @if(session('error'))
              <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($errors->any())
              <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                  @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            @php $activeTicket = $tickets->first(); @endphp

            @if($activeTicket)
            <form action="{{ route('ticket.store') }}" method="POST" id="ticket-form">
              @csrf
              <div class="mb-4">
                <label class="form-label">
                  <i class="bi bi-envelope-fill me-1 text-orange"></i>Email Pembeli
                </label>
                <input 
                  type="email" 
                  name="email" 
                  class="form-control" 
                  required 
                  placeholder="nama@gmail.com"
                  value="{{ old('email', Auth::check() ? Auth::user()->email : '') }}"
                  {{ Auth::check() ? 'readonly' : '' }}
                />
                <div class="form-hint">
                  <i class="bi bi-info-circle me-1"></i>E-ticket akan dikirim ke email ini
                </div>
                
                @if (!Auth::check())
                  <div class="mt-3">
                    <a href="{{ route('google.login') }}" class="btn-google-login">
                      <i class="fab fa-google"></i> Login dengan Google
                    </a>
                  </div>
                @endif
              </div>

              <input type="hidden" name="qty" id="ticketQty" value="0">
              <div id="ticket-hidden-inputs"></div>

              <!-- Visitor List -->
              <div id="pengunjung-list"></div>

              <div class="mt-4">
                <button type="submit" class="btn-checkout" id="checkout-btn" disabled>
                  <i class="bi bi-cart-check-fill me-2"></i>Checkout Sekarang
                </button>
              </div>
            </form>
            @else
              <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle me-2"></i>Tiket belum tersedia saat ini.
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@if($activeTicket)
  <script>
    const maxQty = {{ $event->max_tickets_per_email }};
    let cart = {};
    let order = [];
    let savedValues = [];

    function showPageAlert(message) {
      const alertBox = document.getElementById('page-alert');
      document.getElementById('page-alert-text').innerText = message;
      alertBox.classList.add('show');
      setTimeout(() => alertBox.classList.remove('show'), 3000);
    }

    function renderTicketControls(ticketId, qty = 0) {
      const control = document.getElementById(`ticket-control-${ticketId}`);
      if (!control) return;
      const price = parseInt(control.dataset.price || 0);
      const stock = parseInt(control.dataset.stock || 0);

      if (stock === 0) {
        control.innerHTML = `<span class="badge-sold">SOLD OUT</span>`;
        return;
      }

      if (qty > 0) {
        control.innerHTML = `
          <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn-ticket-control" onclick="decreaseTicket(${ticketId})">
              <i class="bi bi-dash-lg"></i>
            </button>
            <span class="ticket-qty-display">${qty}</span>
            <button type="button" class="btn-ticket-control" onclick="addTicket(${ticketId})">
              <i class="bi bi-plus-lg"></i>
            </button>
          </div>`;
      } else {
        control.innerHTML = `
          <button type="button" class="btn-add-ticket" onclick="addTicket(${ticketId})">
            <i class="bi bi-plus-lg me-1"></i>Tambah
          </button>`;
      }
    }

    function addTicket(ticketId) {
      const control = document.getElementById(`ticket-control-${ticketId}`);
      if (!control) return;
      const stock = parseInt(control.dataset.stock || 0);

      const totalQty = order.length;
      if (totalQty + 1 > maxQty) {
        showPageAlert(`Maksimal pembelian per email adalah ${maxQty} tiket.`);
        return;
      }

      const cur = cart[ticketId] || 0;
      if (cur + 1 > stock) {
        showPageAlert(`Stok tiket ini hanya tersisa ${stock} buah.`);
        return;
      }

      cart[ticketId] = cur + 1;
      order.push(ticketId);
      renderTicketControls(ticketId, cart[ticketId]);
      updateSummary();
    }

    function decreaseTicket(ticketId) {
      const cur = cart[ticketId] || 0;
      if (cur <= 0) return;

      cart[ticketId] = cur - 1;
      const idx = order.lastIndexOf(ticketId);
      if (idx !== -1) order.splice(idx, 1);
      if (cart[ticketId] === 0) delete cart[ticketId];

      renderTicketControls(ticketId, cart[ticketId] || 0);
      updateSummary();
    }

    function updateSummary() {
      const totalQty = order.length;
      let totalPrice = 0;

      Object.keys(cart).forEach(ticketId => {
        const control = document.getElementById(`ticket-control-${ticketId}`);
        const price = parseInt(control?.dataset?.price || 0);
        const qty = cart[ticketId] || 0;
        totalPrice += price * qty;
      });

      document.getElementById('ticket-count').innerText = totalQty;
      document.getElementById('total-final').innerText = totalPrice.toLocaleString('id-ID');
      document.getElementById('checkout-btn').disabled = totalQty === 0;
      document.getElementById('ticketQty').value = totalQty;

      const hiddenWrap = document.getElementById('ticket-hidden-inputs');
      if (hiddenWrap) {
        hiddenWrap.innerHTML = '';
        Object.keys(cart).forEach(ticketId => {
          hiddenWrap.insertAdjacentHTML('beforeend', `<input type="hidden" name="ticket_id[]" value="${ticketId}">`);
          hiddenWrap.insertAdjacentHTML('beforeend', `<input type="hidden" name="qty[]" value="${cart[ticketId]}">`);
        });
      }

      updateFormFields(totalQty);
    }

function updateFormFields(qty) {
  const wrapper = document.getElementById('pengunjung-list');
  const old = [];
  wrapper.querySelectorAll('.visitor-entry').forEach((entry, i) => {
    const nm = entry.querySelector('input[name="name[]"]')?.value || '';
    const ph = entry.querySelector('input[name="phone[]"]')?.value || '';
    old[i] = { name: nm, phone: ph };
  });

  wrapper.innerHTML = '';
  savedValues = savedValues.slice(0, qty);

  // ambil data tiket dari order
  for (let i = 0; i < qty; i++) {
    const ticketId = order[i];
    const control = document.getElementById(`ticket-control-${ticketId}`);
    const ticketName = control?.closest('.ticket-item')?.querySelector('.ticket-name')?.innerText || 'Tiket';

    const div = document.createElement('div');
    div.className = 'visitor-entry fade-in';
    div.dataset.index = i;

    div.innerHTML = `
      <button type="button" class="btn-remove-visitor" title="Hapus pengunjung">
        <i class="bi bi-trash"></i>
      </button>
      <div class="visitor-number">
        <i class="bi bi-person-fill me-2"></i>Data Pengunjung ${i + 1}
        <span class="badge bg-orange-100 text-orange-800 ms-2">${ticketName}</span>
      </div>
      <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="name[]" required class="form-control" placeholder="Nama sesuai KTP" />
      </div>
      <div>
        <label class="form-label">No. Telepon</label>
        <input type="text" name="phone[]" required class="form-control" placeholder="08xxxxxxxxxx" />
      </div>`;

    wrapper.appendChild(div);

    const nameInput = div.querySelector('input[name="name[]"]');
    const phoneInput = div.querySelector('input[name="phone[]"]');
    const trashBtn = div.querySelector('.btn-remove-visitor');

    if (old[i]) {
      nameInput.value = old[i].name;
      phoneInput.value = old[i].phone;
      savedValues[i] = { name: old[i].name, phone: old[i].phone };
    } else if (!savedValues[i]) {
      savedValues[i] = { name: '', phone: '' };
    }

    const syncSaved = () => { savedValues[i] = { name: nameInput.value, phone: phoneInput.value }; };
    nameInput.addEventListener('input', syncSaved);
    phoneInput.addEventListener('input', syncSaved);

    trashBtn.addEventListener('click', () => {
      const idx = Number(div.dataset.index);
      removePengunjung(idx);
    });
  }
}


    function removePengunjung(index) {
      index = Number(index);
      if (isNaN(index) || index < 0 || index >= order.length) return;

      const ticketId = order.splice(index, 1)[0];
      if (ticketId) {
        cart[ticketId] = (cart[ticketId] || 1) - 1;
        if (cart[ticketId] <= 0) delete cart[ticketId];
      }

      savedValues.splice(index, 1);
      updateSummary();
    }

    window.addEventListener('DOMContentLoaded', () => {
      document.querySelectorAll('.ticket-control').forEach(ctrl => {
        const id = ctrl.id.replace('ticket-control-', '');
        renderTicketControls(id, 0);
      });

      const initialQty = (maxQty === 1) ? 1 : 0;
      if (initialQty === 1) {
        const initialTicketId = {{ $activeTicket->id }};
        addTicket(initialTicketId);
      }
    });

    document.getElementById('ticket-form')?.addEventListener('submit', function(e) {
      const phoneInputs = document.querySelectorAll('input[name="phone[]"]');
      let valid = true;
      let message = "";

      phoneInputs.forEach((input, i) => {
        const val = input.value.trim();

        if (!/^[0-9]+$/.test(val)) {
          valid = false;
          message = `Nomor telepon pengunjung ${i+1} hanya boleh berisi angka.`;
        } else if (val.length < 9 || val.length > 15) {
          valid = false;
          message = `Nomor telepon pengunjung ${i+1} tidak valid (9–15 digit).`;
        }
      });

      if (!valid) {
        e.preventDefault();
        showPageAlert(message);
      }
    });
  </script>
@endif
@endsection