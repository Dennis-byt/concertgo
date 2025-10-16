<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionMerch;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Mail\TicketWithPDF;
use App\Mail\MerchInvoiceWithPDF;
use Illuminate\Support\Facades\DB;

class WebhookController extends Controller
{
    /**
     * 🔹 Generate QR Code untuk tiket
     */
    public function generateTicketQRCode($transaction)
    {
        try {
            $qrPath = base_path('public_html/qrcodes');
            if (!File::exists($qrPath)) {
                File::makeDirectory($qrPath, 0755, true);
            }

            $qrData = route('absen.form', ['kode' => $transaction->kode_unik]);
            $qrFileName = 'ticket_' . $transaction->kode_unik . '.png';
            $qrFullPath = $qrPath . '/' . $qrFileName;

            QrCode::format('png')->size(300)->generate($qrData, $qrFullPath);

            $transaction->qr_code = 'qrcodes/' . $qrFileName;
            $transaction->save();

            Log::info('QR Code generated for ticket', ['transaction_id' => $transaction->id]);
        } catch (\Exception $e) {
            Log::error('Failed to generate ticket QR Code', [
                'error' => $e->getMessage(),
                'transaction_id' => $transaction->id
            ]);
        }
    }

    /**
     * 🔹 Generate QR Code untuk merch
     */
    public function generateMerchQRCode($transaction)
    {
        try {
            $qrPath = base_path('public_html/qrcodes_merch');
            if (!File::exists($qrPath)) {
                File::makeDirectory($qrPath, 0755, true);
            }

            $qrData = route('guests.merch.qr', ['kode_unik' => $transaction->kode_unik]);
            $qrFileName = 'merch_' . $transaction->kode_unik . '.png';
            $qrFullPath = $qrPath . '/' . $qrFileName;

            QrCode::format('png')->size(300)->generate($qrData, $qrFullPath);

            $transaction->qr_code = 'qrcodes_merch/' . $qrFileName;
            $transaction->save();

            Log::info('Merch QR Code generated', ['transaction_merch_id' => $transaction->id]);
        } catch (\Exception $e) {
            Log::error('Failed to generate merch QR Code', [
                'error' => $e->getMessage(),
                'transaction_merch_id' => $transaction->id
            ]);
        }
    }

    /**
     * 🔹 Callback handler untuk Midtrans
     */
    public function handleCallback(Request $request)
    {
        $data = $request->all();
        Log::info('Midtrans Webhook Received:', $data);

        // Verifikasi signature key (keamanan)
        $serverKey = config('midtrans.server_key');
        $expectedSignature = hash('sha512', 
            $data['order_id'] . $data['status_code'] . $data['gross_amount'] . $serverKey
        );

        if (!isset($data['signature_key']) || $data['signature_key'] !== $expectedSignature) {
            Log::warning('Invalid Midtrans signature detected.');
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $orderId = $data['order_id'] ?? null;
        $transactionStatus = $data['transaction_status'] ?? null;

        if (!$orderId || !$transactionStatus) {
            return response()->json(['message' => 'Invalid payload'], 400);
        }

        // Contoh order_id: TRX-12-1738846342
        $transactionId = (int) str_replace('TRX-', '', explode('-', $orderId)[1] ?? 0);

        // Cek apakah ini transaksi tiket
        $transaction = Transaction::find($transactionId);
        if ($transaction) {
            return $this->updateTicketTransaction($transaction, $transactionStatus);
        }

        // Cek apakah ini transaksi merch
        $merch = TransactionMerch::find($transactionId);
        if ($merch) {
            return $this->updateMerchTransaction($merch, $transactionStatus);
        }

        Log::warning('Transaction not found for order_id: ' . $orderId);
        return response()->json(['message' => 'Transaction not found'], 404);
    }

    /**
     * 🔹 Update status transaksi Tiket
     */
private function updateTicketTransaction($transaction, $status)
{
    try {
        if (in_array($status, ['capture', 'settlement'])) {
            // ✅ Pembayaran sukses
            $transaction->update([
                'payment_status' => 'paid',
                'paid_time' => now(),
            ]);

            $this->generateTicketQRCode($transaction);
            $this->sendTicketEmail($transaction);

            Log::info('✅ Ticket transaction marked as PAID', [
                'transaction_id' => $transaction->id,
                'event_id' => $transaction->event_id,
            ]);
        } 
        
        elseif (in_array($status, ['deny', 'cancel', 'expire'])) {
            // ❌ Pembayaran gagal / expired
            $transaction->update(['payment_status' => 'failed']);

            Log::info('⚠️ Pembayaran gagal / expired, proses pengembalian stok...', [
                'transaction_id' => $transaction->id,
                'status' => $status,
                'event_id' => $transaction->event_id,
            ]);

            // 🔁 Ambil semua tiket yang terkait dengan transaksi ini
            $attendees = DB::table('ticket_attendees')
                ->where('transaction_id', $transaction->id)
                ->get();

            $jumlahDikembalikan = 0;

            foreach ($attendees as $attendee) {
                DB::table('tickets')
                    ->where('id', $attendee->ticket_id)
                    ->increment('stock', 1);
                $jumlahDikembalikan++;
            }

            if ($jumlahDikembalikan > 0) {
                Log::info('🎟️ Stok tiket dikembalikan karena transaksi gagal/expired', [
                    'transaction_id' => $transaction->id,
                    'jumlah_tiket_dikembalikan' => $jumlahDikembalikan,
                ]);
            } else {
                Log::warning('⚠️ Tidak ditemukan tiket untuk dikembalikan', [
                    'transaction_id' => $transaction->id,
                ]);
            }
        } 
        
        elseif ($status === 'pending') {
            // ⏳ Menunggu pembayaran
            $transaction->update(['payment_status' => 'pending']);
            Log::info('🕒 Pembayaran pending', [
                'transaction_id' => $transaction->id,
                'event_id' => $transaction->event_id,
            ]);
        }

        return response()->json(['message' => 'Ticket transaction updated'], 200);

    } catch (\Exception $e) {
        Log::error('❌ Error updating ticket transaction', [
            'error' => $e->getMessage(),
            'transaction_id' => $transaction->id,
        ]);
        return response()->json(['message' => 'Error processing transaction'], 500);
    }
}



    /**
     * 🔹 Update status transaksi Merch
     */
    private function updateMerchTransaction($merch, $status)
    {
        try {
            if (in_array($status, ['capture', 'settlement'])) {
                $merch->update([
                    'payment_status' => 'paid',
                    'paid_time' => now(),
                ]);

                $this->generateMerchQRCode($merch);
                $this->sendMerchEmail($merch);

                Log::info('Merch transaction marked as PAID', ['transaction_merch_id' => $merch->id]);
            } elseif (in_array($status, ['deny', 'cancel', 'expire'])) {
                $merch->update(['payment_status' => 'failed']);
            } elseif ($status === 'pending') {
                $merch->update(['payment_status' => 'pending']);
            }

            return response()->json(['message' => 'Merch transaction updated'], 200);
        } catch (\Exception $e) {
            Log::error('Error updating merch transaction', [
                'error' => $e->getMessage(),
                'transaction_merch_id' => $merch->id
            ]);
            return response()->json(['message' => 'Error processing transaction'], 500);
        }
    }

    /**
     * 🔹 Kirim Email Tiket
     */
    public function sendTicketEmail($transaction)
    {
        try {
            Mail::to($transaction->email)->send(new TicketWithPDF($transaction));
            Log::info('Ticket email sent successfully', [
                'transaction_id' => $transaction->id
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send ticket email', [
                'error' => $e->getMessage(),
                'transaction_id' => $transaction->id
            ]);
        }
    }

    /**
     * 🔹 Kirim Email Merch
     */
    public function sendMerchEmail($merch)
    {
        try {
            Mail::to($merch->email)->send(new MerchInvoiceWithPDF($merch));
            Log::info('Merch email sent successfully', [
                'transaction_merch_id' => $merch->id
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send merch email', [
                'error' => $e->getMessage(),
                'transaction_merch_id' => $merch->id
            ]);
        }
    }
}
