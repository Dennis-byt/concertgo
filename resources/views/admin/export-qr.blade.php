<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tiket Acara</title>
<style>
    /* Global Reset & Body */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif; /* Mengganti font untuk kesan modern */
        background: #f4f6f9; /* Latar belakang lebih netral */
        padding: 20px;
    }

    /* Ticket Container */
    .ticket {
        background: #ffffff;
        border-radius: 20px; /* Radius sedikit lebih besar */
        overflow: hidden;
        max-width: 420px; /* Ukuran yang lebih fokus */
        margin: 0 auto;
        box-shadow: 0 12px 35px rgba(255, 107, 0, 0.1); /* Bayangan yang lebih dalam */
        border: none; /* Menghilangkan border luar yang tebal */
        position: relative;
    }

    /* Header */
    .ticket-header {
        /* Warna yang lebih solid dan elegan */
        background: linear-gradient(135deg, #e65200 0%, #ff8c00 100%);
        color: #ffffff;
        padding: 25px 20px;
        text-align: center;
        position: relative;
        z-index: 2; /* Pastikan di atas efek sobekan */
    }

    /* Efek sobekan/perforasi pada batas header-body */
    .ticket-header::after {
        content: '';
        position: absolute;
        bottom: -15px; /* Setengah dari tinggi untuk posisi tengah */
        left: 0;
        right: 0;
        height: 30px;
        background: radial-gradient(circle at 50% 100%, transparent 10px, #ffffff 10px);
        background-size: 30px 30px; /* Jarak dan ukuran lingkaran */
        z-index: 1;
    }

    .ticket-header img {
        height: 40px;
        filter: invert(1);
        margin-bottom: 8px;
    }
    
    .ticket-header h1 {
        font-size: 22px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    /* Body */
    .ticket-body {
        padding: 25px 20px 20px;
        background: #ffffff;
        position: relative;
        z-index: 3;
    }

    /* Info Row - Grid Layout */
    .info-row {
        grid-template-columns: 1fr 1fr;
        gap: 10px; /* Jarak lebih besar */
        margin-bottom: 15px;
    }
    
    .info-col {
        padding: 12px;
        background: #fcf4ec; /* Warna latar belakang yang lebih lembut */
        border: 1px solid #ffcc99; /* Border lebih tipis dan lembut */
        border-radius: 10px;
        font-size: 13px; /* Ukuran font sedikit lebih besar */
    }
    
    .info-col strong {
        color: #e65200; /* Warna yang lebih gelap untuk kontras yang lebih baik */
        font-size: 10px;
        margin-bottom: 3px;
    }

    .info-col .value {
        color: #1a1a1a; /* Warna yang sangat gelap */
        font-weight: 600;
    }

    /* Event Info */
    .ticket-info {
        background: #fff8f0;
        border: 1px solid #ffd699;
        border-left: 5px solid #ff6b00; /* Garis batas oranye di kiri untuk penekanan */
        border-radius: 10px;
        padding: 12px 15px;
        margin-bottom: 15px;
        font-size: 13px;
        line-height: 1.6;
    }

    .ticket-info strong {
        color: #e65200;
        font-weight: 700;
        min-width: 80px;
        display: inline-block; /* Agar teks sejajar */
    }

    .ticket-info span {
        color: #444;
    }

    /* Attendees */
    .attendees {
        background: #ffffff;
        border: 2px solid #ffcc99; /* Mengganti dashed menjadi solid untuk struktur yang lebih baik */
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 15px;
        font-size: 13px;
    }

    .attendees-title {
        color: #e65200;
        font-size: 12px;
        margin-bottom: 10px;
        padding-bottom: 5px;
        border-bottom: 1px solid #ffe0cc;
    }
    
    .attendee-item {
        padding: 8px 0;
    }

    .attendee-item:not(:last-child) {
        border-bottom: none; /* Menghapus garis bawah pada item */
        margin-bottom: 0;
    }

    .attendees p {
        margin: 2px 0;
        font-size: 13px;
    }
    
    .attendees strong {
        color: #666; /* Mengubah warna label menjadi abu-abu gelap */
        min-width: 80px;
        font-weight: 500; /* Sedikit lebih ringan */
    }

    /* QR Code */
    .qr-section {
        text-align: center;
        margin: 15px 0;
    }
    
    .qrcode {
        padding: 15px;
        border: 2px solid #ff9500;
        border-radius: 15px;
        background: #ffffff;
        box-shadow: 0 6px 15px rgba(255, 107, 0, 0.1);
    }
    
    .qrcode img {
        width: 150px;
        height: 150px;
        display: block; /* Menghilangkan celah bawah yang tidak perlu */
    }

    /* Note */
    .note {
        font-size: 11px;
        color: #666;
        padding: 10px;
        background: #fff8f0;
        border-radius: 8px;
        border: 1px solid #ffd699;
        margin-top: 15px;
    }
    
    .note strong {
        color: #ff6b00;
        font-weight: 700;
    }

    /* Footer */
    .ticket-footer {
        background: #f7f7f7; /* Footer lebih netral */
        padding: 15px;
        font-size: 10px;
        color: #888;
        border-top: 1px solid #eee;
    }
</style>
</head>
<body>
    <div class="ticket">
        <!-- Header -->
        <div class="ticket-header">
            <img src="{{ public_path('logo.PNG') }}" alt="Logo">
            <h1>{{ $guest->event->title ?? 'Nama Acara' }}</h1>
        </div>

        <!-- Body -->
        <div class="ticket-body">
            <!-- Email + Date Row -->
            <div class="info-row">
                <div class="info-col">
                    <strong> EMAIL</strong>
                    <div class="value">{{ $guest->email ?? '-' }}</div>
                </div>
                <div class="info-col">
                    <strong> TANGGAL</strong>
                    <div class="value">{{ $guest->event->date ? \Carbon\Carbon::parse($guest->event->date)->translatedFormat('d M Y') : '-' }}</div>
                </div>
            </div>

            <!-- Informasi Event & Tiket -->
            <div class="ticket-info">
                <strong> Event:</strong> {{ $guest->event->title ?? 'Tidak diketahui' }}<br>

                @php
                    // Kelompokkan tiket berdasarkan nama tiket
                    $ticketGroups = $guest->attendees->groupBy(fn($a) => $a->ticket->name ?? 'Tidak diketahui');
                @endphp

                @if($ticketGroups->isNotEmpty())
                    <strong> Jenis Tiket:</strong><br>
                    @foreach($ticketGroups as $ticketName => $group)
                        • {{ $ticketName }} ({{ count($group) }}x)
                        - Rp {{ number_format(optional($group->first()->ticket)->price ?? 0, 0, ',', '.') }}<br>
                    @endforeach
                @else
                    <strong> Jenis Tiket:</strong> Tidak diketahui
                @endif
            </div>

            <!-- Attendees -->
            <div class="attendees">
                <div class="attendees-title">Data Pengunjung</div>
                @foreach($guest->attendees as $attendee)
                    <div class="attendee-item">
                        <p><strong> Nama:</strong> {{ $attendee->name ?? '-' }}</p>
                        <p><strong> No. HP:</strong> {{ $attendee->phone_number ?? '-' }}</p>
                        <p><strong> Jenis Tiket:</strong> {{ $attendee->ticket->name ?? 'Tidak diketahui' }}</p>
                    </div>
                @endforeach
            </div>

            <!-- QR Code -->
            <div class="qr-section">
                <div class="qrcode">
                    <img src="{{ base_path('public_html/qrcodes/ticket_' . $guest->kode_unik . '.png') }}" width="160" height="160" alt="QR Code">
                </div>
            </div>

            <div class="note">
                <strong> Penting!</strong> Tunjukkan QR Code ini saat memasuki venue acara <strong>{{ $guest->event->title ?? 'Acara' }}</strong>
            </div>
        </div>

        <!-- Footer -->
        <div class="ticket-footer">
            Tiket ini sah tanpa tanda tangan • © {{ date('Y') }} {{ $guest->event->title ?? 'Event' }} Committee
        </div>
    </div>
</body>
</html>
