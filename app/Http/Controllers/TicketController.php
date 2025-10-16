<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Illuminate\Support\Facades\Auth;


class TicketController extends Controller
{

    public function form(Request $request)
    {
        $eventId = $request->query('event_id');

        if (!$eventId) {
            abort(404, 'Event tidak ditemukan.');
        }

        $event = DB::table('events')->where('id', $eventId)->first();
        if (!$event) {
            abort(404, 'Event tidak ditemukan.');
        }

        $tickets = DB::table('tickets')->where('event_id', $eventId)->get();

        return view('ticket.form', compact('event', 'tickets'));
    }

    public function store(Request $request)
    {
        $firstTicket = DB::table('tickets')->where('id', $request->ticket_id[0] ?? null)->first();
        if (!$firstTicket) {
            return back()->with('error', 'Tiket tidak ditemukan.')->withInput();
        }

        $event = DB::table('events')->where('id', $firstTicket->event_id)->first();
        if (!$event) {
            return back()->with('error', 'Event tidak ditemukan.')->withInput();
        }

        $email = Auth::check() ? Auth::user()->email : $request->email;

        $request->validate([
            'email' => [
                'required', 'email',
                function ($attribute, $value, $fail) use ($event) {
                    if ($event->max_tickets_per_email == 1) {
                        $exists = DB::table('transactions')
                            ->join('ticket_attendees', 'transactions.id', '=', 'ticket_attendees.transaction_id')
                            ->join('tickets', 'ticket_attendees.ticket_id', '=', 'tickets.id')
                            ->where('tickets.event_id', $event->id)
                            ->where('transactions.email', $value)
                            ->exists();

                        if ($exists) {
                            $fail('Email ini sudah digunakan untuk event ini.');
                        }
                    }
                }
            ],
            'name'      => 'required|array|min:1|max:' . $event->max_tickets_per_email,
            'name.*'    => 'required|string',
            'phone'     => 'array',
            'phone.*'   => 'nullable|string',
            'ticket_id'   => 'required|array',
            'ticket_id.*' => 'integer|exists:tickets,id',
            'qty'         => 'required|array',
            'qty.*'       => 'integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $total = 0;

            foreach ($request->ticket_id as $i => $ticketId) {
                $ticket = DB::table('tickets')->where('id', $ticketId)->lockForUpdate()->first();

                if (!$ticket) {
                    return back()->with('error', 'Tiket tidak ditemukan.')->withInput();
                }

                $qty = $request->qty[$i] ?? 0;
                if ($ticket->stock < $qty) {
                    return back()->with('error', "Stok tiket {$ticket->name} tidak mencukupi.")->withInput();
                }

                DB::table('tickets')->where('id', $ticketId)
                    ->update(['stock' => $ticket->stock - $qty]);

                $total += $ticket->price * $qty;
            }

            // simpan transaksi
            $transactionId = DB::table('transactions')->insertGetId([
                'event_id'       => $event->id,
                'email'          => $request->email,
                'checkout_time'  => now(),
                'payment_status' => $total == 0 ? 'paid' : 'unpaid',
                'kode_unik'      => strtoupper(Str::random(10)),
                'total_amount'   => $total,
                'created_at'     => now(),
                'updated_at'     => now()
            ]);

            foreach ($request->name as $i => $name) {
                DB::table('ticket_attendees')->insert([
                    'transaction_id' => $transactionId,
                    'ticket_id'      => $request->ticket_id[0],
                    'name'           => $name,
                    'phone_number'   => $request->phone[$i] ?? null,
                ]);
            }

            // Jika transaksi gratis
            if ($total == 0) {
                $transaction = \App\Models\Transaction::find($transactionId);
                $transaction->payment_status = 'paid';
                $transaction->paid_time = now();
                $transaction->save();

                app(\App\Http\Controllers\WebhookController::class)->generateTicketQRCode($transaction);
                app(\App\Http\Controllers\WebhookController::class)->sendTicketEmail($transaction);

                DB::commit();
                return redirect()->route('ticket.success', ['id' => $transactionId])
                    ->with('success', 'Pendaftaran berhasil. Tiket telah dikirim.');
            }

            // ==== Proses pembayaran Midtrans ====
            $orderId = 'TRX-' . $transactionId . '-' . time();

            $params = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => $total,
                ],
                'customer_details' => [
                    'email' => $request->email,
                ],
                'item_details' => [
                    [
                        'id' => 'TICKET-' . $event->id,
                        'price' => $total,
                        'quantity' => 1,
                        'name' => 'Pembelian Tiket ' . $event->title,
                    ]
                ],
                'callbacks' => [
                    'finish' => route('ticket.success', ['id' => $transactionId]),
                    'error'  => route('ticket.failed', ['id' => $transactionId]),
                ],
                    'expiry' => [
                    'start_time' => date("Y-m-d H:i:s O"), // waktu mulai
                    'unit' => 'minutes', // bisa 'minutes', 'hours', 'days'
                    'duration' => 1, // contoh: 15 menit sebelum kadaluarsa
                ]
            ];


        // 🔹 Log konfigurasi Midtrans
        // Di dalam store(), sebelum Snap::getSnapToken()
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized = config('midtrans.is_sanitized');
        \Midtrans\Config::$is3ds = config('midtrans.is_3ds');

        Log::info('Midtrans Config:', [
            'serverKey' => \Midtrans\Config::$serverKey,
            'isProduction' => \Midtrans\Config::$isProduction,
            'isSanitized' => \Midtrans\Config::$isSanitized,
            'is3ds' => \Midtrans\Config::$is3ds,
            'orderParams' => $params,
        ]);

        try {
            $snapToken = Snap::getSnapToken($params);
            Log::info('Snap token generated successfully', ['snapToken' => $snapToken]);
        } catch (\Exception $e) {
            Log::error('Midtrans Snap error: ' . $e->getMessage(), [
                'serverKey' => \Midtrans\Config::$serverKey,
                'isProduction' => \Midtrans\Config::$isProduction,
                'orderParams' => $params
            ]);
            throw $e;
        }

        DB::table('transactions')->where('id', $transactionId)->update([
            'midtrans_token' => $snapToken,
            'midtrans_order_id' => $orderId,
        ]);

        DB::commit();
        return redirect()->route('ticket.payment', ['id' => $transactionId]);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error saat checkout: ' . $e->getMessage());
        return back()->with('error', 'DB Error: ' . $e->getMessage());
    }
    }

    public function payment($id)
        {
            $transaction = DB::table('transactions')->find($id);
            $details = DB::table('ticket_attendees')->where('transaction_id', $id)->get();

            if (!$transaction) {
                abort(404, 'Transaksi tidak ditemukan');
            }

            $ticket = null;
            if ($details->isNotEmpty()) {
                $ticketId = $details->first()->ticket_id;
                $ticket = DB::table('tickets')->where('id', $ticketId)->first();
            }

            $hargaTiket = $ticket ? $ticket->price : 0;
            $totalBayar = $transaction->total_amount;
            $snapToken  = $transaction->midtrans_token;

            // === 🔥 Tambahan logika countdown berdasarkan waktu checkout dari database ===
            $limitSeconds = 60; // waktu batas pembayaran: 1 menit 20 detik
            $checkoutTime = \Carbon\Carbon::parse($transaction->checkout_time);
            $expiryTime = $checkoutTime->copy()->addSeconds($limitSeconds);
            $remainingSeconds = max(0, now()->diffInSeconds($expiryTime, false));

            // Jika waktu sudah habis dan belum dibayar → redirect otomatis ke failed
            if ($remainingSeconds <= 0 && $transaction->payment_status !== 'paid') {
                return redirect()->route('ticket.failed', ['id' => $id]);
            }

            return view('ticket.payment', compact(
                'transaction',
                'details',
                'hargaTiket',
                'totalBayar',
                'snapToken',
                'remainingSeconds'
            ));
        }


    public function cancel($id)
    {
        DB::beginTransaction();
        try {
            $transaction = DB::table('transactions')->where('id', $id)->first();

            if (!$transaction) {
                return back()->with('error', 'Transaksi tidak ditemukan.');
            }
            if ($transaction->payment_status == 'paid') {
                return back()->with('error', 'Transaksi ini sudah dibayar dan tidak dapat dibatalkan.');
            }

            $attendees = DB::table('ticket_attendees')->where('transaction_id', $id)->get();
            foreach ($attendees as $attendee) {
                DB::table('tickets')->where('id', $attendee->ticket_id)->increment('stock', 1);
            }

            DB::table('ticket_attendees')->where('transaction_id', $id)->delete();
            DB::table('transactions')->where('id', $id)->delete();

            DB::commit();
            return redirect('/')->with('success', 'Transaksi berhasil dibatalkan dan stok tiket telah dikembalikan.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saat membatalkan transaksi: ' . $e->getMessage());
            return back()->with('error', 'Gagal membatalkan transaksi.');
        }
    }

    public function success($id)
    {
        $transaction = DB::table('transactions')->find($id);
        if (!$transaction) {
            abort(404, 'Transaksi tidak ditemukan');
        }

        $details = DB::table('ticket_attendees')->where('transaction_id', $id)->get();

        if ($transaction->payment_status !== 'paid') {
            $hargaTiket = $details->isNotEmpty() ? 50000 : 0;
            $totalBayar = $transaction->total_amount;

            return view('ticket.payment', [
                'transaction'  => $transaction,
                'details'      => $details,
                'hargaTiket'   => $hargaTiket,
                'totalBayar'   => $totalBayar,
                'errorMessage' => 'Pembayaran belum terverifikasi. Silakan selesaikan pembayaran Anda.'
            ]);
        }

        return view('ticket.success', [
            'transaction' => $transaction,
            'details'     => $details
        ]);
    }

public function failed($id)
{
    $transaction = DB::table('transactions')->find($id);

    if (!$transaction) {
        abort(404, 'Transaksi tidak ditemukan');
    }

    // Ambil detail pembeli dari tabel ticket_attendees
    $details = DB::table('ticket_attendees')
        ->where('transaction_id', $id)
        ->get();

    // 🔁 Jika transaksi belum dibayar, kembalikan stok tiket
    if ($transaction->payment_status !== 'paid') {

        Log::info('⚠️ Pembayaran gagal / belum dibayar, kembalikan stok tiket...', [
            'transaction_id' => $transaction->id,
            'payment_status' => $transaction->payment_status,
        ]);

        $jumlahDikembalikan = 0;

        foreach ($details as $attendee) {
            DB::table('tickets')
                ->where('id', $attendee->ticket_id)
                ->increment('stock', 1);

            $jumlahDikembalikan++;
        }

        // Update status transaksi jadi "failed"
        DB::table('transactions')
            ->where('id', $id)
            ->update(['payment_status' => 'failed']);

        if ($jumlahDikembalikan > 0) {
            Log::info('🎟️ Stok tiket dikembalikan dari halaman failed', [
                'transaction_id' => $transaction->id,
                'jumlah_tiket_dikembalikan' => $jumlahDikembalikan,
            ]);
        } else {
            Log::warning('⚠️ Tidak ditemukan tiket untuk dikembalikan', [
                'transaction_id' => $transaction->id,
            ]);
        }
    } else {
        Log::info('✅ Transaksi sudah dibayar, stok tidak dikembalikan', [
            'transaction_id' => $transaction->id,
        ]);
    }

    // Tampilkan halaman failed
    return view('ticket.failed', [
        'transaction' => $transaction,
        'details'     => $details
    ]);
}

}
