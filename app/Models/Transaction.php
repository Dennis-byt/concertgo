<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'event_id',
        'total_price',
        'payment_method',
        'status',
        'email',
        'checkout_time',
        'paid_time',
        'payment_status',
        'xendit_invoice_id',
        'xendit_invoice_url',
        'midtrans_order_id',
        'midtrans_token',
        'qr_code',
        'total_amount',
        'kode_unik',
        'expired_handled', // ✅ Tambahan penting agar webhook & cron bisa update
    ];

    /**
     * Relasi ke tabel event
     */
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'id');
    }

    /**
     * Relasi ke tabel ticket_attendees
     */
    public function attendees()
    {
        return $this->hasMany(TicketAttendee::class, 'transaction_id');
    }

    /**
     * Aktifkan timestamps (created_at & updated_at)
     */
    public $timestamps = true;

    /**
     * Cek apakah transaksi sudah expired (opsional helper)
     */
    public function isExpired($limitMinutes = 15)
    {
        return $this->payment_status === 'unpaid' &&
               now()->diffInMinutes($this->checkout_time) > $limitMinutes;
    }
}
