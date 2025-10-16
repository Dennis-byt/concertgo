@extends('layouts.app')

@section('title', 'Tentang Kami - ConcertGo')

@section('content')
<div class="container mx-auto px-6 lg:px-16 xl:px-24 2xl:px-32 py-10">
    <div class="bg-white shadow-lg rounded-xl p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Tentang Kami</h1>

        <p class="mb-4">
            <strong>ConcertGo</strong> adalah platform yang berfokus pada penyelenggaraan dan promosi acara hiburan, 
            konser musik, serta berbagai kegiatan live performance lainnya. Kami hadir untuk menghubungkan penonton 
            dengan berbagai acara menarik secara lebih mudah dan praktis.
        </p>

        <p class="mb-4">
            Sebagai platform digital, <strong>ConcertGo</strong> berkomitmen untuk memberikan pengalaman pemesanan tiket 
            yang cepat, aman, dan nyaman bagi para penikmat hiburan di seluruh Indonesia, khususnya di wilayah Kediri dan sekitarnya.
        </p>

        <h2 class="text-xl font-semibold mt-6 mb-3">Layanan Kami</h2>
        <ul class="list-disc list-inside mb-4">
            <li>Pemesanan dan pembelian tiket acara secara online</li>
            <li>Informasi dan promosi konser atau event hiburan</li>
            <li>Dukungan teknis dalam pelaksanaan acara</li>
            <li>Manajemen dan publikasi event bagi penyelenggara</li>
        </ul>

        <h2 class="text-xl font-semibold mt-6 mb-3">Keterkaitan dengan Website Ticketing</h2>
        <p class="mb-4">
            Website ticketing ini dikelola langsung oleh <strong>ConcertGo</strong> sebagai media utama dalam 
            memfasilitasi pembelian tiket acara secara online. Dengan sistem yang mudah digunakan, pengguna dapat 
            menemukan, memilih, dan membeli tiket berbagai konser atau event yang tersedia dengan aman dan cepat.
        </p>

        <h2 class="text-xl font-semibold mt-6 mb-3">Kontak Kami</h2>
        <p>
            📧 Email: <a href="mailto:concertgo@gmail.com" class="text-blue-600 hover:underline">concertgo@gmail.com</a><br>
            📞 WhatsApp: +6285230088828<br>
            📍 Alamat: Balowerti, Kota Kediri, Provinsi Jawa Timur, Indonesia
        </p>
    </div>
</div>
@endsection
