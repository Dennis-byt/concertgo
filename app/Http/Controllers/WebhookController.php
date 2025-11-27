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
use Illuminate\Support\Facades\Http; // ✅ Tambahan UNTUK WHATSAPP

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
     * ✅ FUNGSI KIRIM WHATSAPP VIA FONNTE
     */
    private function sendWhatsapp($target, $message)
    {
        $token = env('FONNTE_TOKEN');

        if (!$token) {
            Log::error('FONNTE_TOKEN belum diatur di .env');
            return;
        }

        // Format nomor 08xxx → 628xxx
        $target = preg_replace('/^0/', '62', $target);

        $response = Http::withHeaders([
            'Authorization' => $token
        ])->post('https://api.fonnte.com/send', [
            'target' => $target,
            'message' => $message,
        ]);

        Log::info('WhatsApp sent', [
            'target' => $target,
            'response' => $response->json()
        ]);
    }


// private function sendWhatsappPDF($target, $caption, $pdfPath)
// {
//     $token = env('FONNTE_TOKEN');

//     if (!$token) {
//         Log::error('FONNTE_TOKEN belum diatur di .env');
//         return;
//     }

//     // Format nomor
//     $target = preg_replace('/[^0-9]/', '', $target);
//     if (!str_starts_with($target, '62')) {
//         $target = '62' . ltrim($target, '0');
//     }

//     // Cek file exists
//     if (!file_exists($pdfPath)) {
//         Log::error('PDF file not found', ['path' => $pdfPath]);
//         return;
//     }

//     // ❗ FIX PALING PENTING
//     // Ubah backslash Windows menjadi forward slash
//     $normalizedPath = str_replace('\\', '/', $pdfPath);

//     try {
//         $curl = curl_init();

//         curl_setopt_array($curl, [
//             CURLOPT_URL => 'https://api.fonnte.com/send',
//             CURLOPT_RETURNTRANSFER => true,
//             CURLOPT_ENCODING => '',
//             CURLOPT_MAXREDIRS => 10,
//             CURLOPT_TIMEOUT => 30,
//             CURLOPT_FOLLOWLOCATION => true,
//             CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//             CURLOPT_CUSTOMREQUEST => 'POST',
//             CURLOPT_POSTFIELDS => [
//                 'target' => $target,
//                 'message' => $caption,

//                 // ❗ WAJIB — gunakan normalizedPath, BUKAN realpath()
//                 'file' => new \CURLFile($normalizedPath),

//                 'filename' => basename($normalizedPath),
//                 'countryCode' => '62',
//             ],
//             CURLOPT_HTTPHEADER => [
//                 'Authorization: ' . $token
//             ],
//         ]);

//         $response = curl_exec($curl);
//         $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
//         $curlError = curl_error($curl);
        
//         curl_close($curl);

//         $result = json_decode($response, true);

//         Log::info('WhatsApp PDF sent via cURL FIXED', [
//             'target' => $target,
//             'file' => basename($normalizedPath),
//             'normalized_path' => $normalizedPath,
//             'http_code' => $httpCode,
//             'response' => $result,
//             'curl_error' => $curlError ?: 'none'
//         ]);

//     } catch (\Exception $e) {
//         Log::error('Exception sending WhatsApp PDF', [
//             'error' => $e->getMessage(),
//             'target' => $target,
//             'file' => $pdfPath
//         ]);
//     }
// }


    /**
     * 🔹 Callback handler untuk Midtrans
     */
    public function handleCallback(Request $request)
    {
        $data = $request->all();
        Log::info('Midtrans Webhook Received:', $data);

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

        $transactionId = (int) str_replace('TRX-', '', explode('-', $orderId)[1] ?? 0);

        $transaction = Transaction::find($transactionId);
        if ($transaction) {
            return $this->updateTicketTransaction($transaction, $transactionStatus);
        }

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

                // ✅ Sukses bayar
                $transaction->update([
                    'payment_status' => 'paid',
                    'paid_time' => now(),
                ]);

                $this->generateTicketQRCode($transaction);
                $this->sendTicketEmail($transaction);

                // ✅ Ambil semua peserta + jenis tiket
                $attendees = DB::table('ticket_attendees')
                    ->join('tickets', 'ticket_attendees.ticket_id', '=', 'tickets.id')
                    ->select('ticket_attendees.name', 'ticket_attendees.phone_number', 'tickets.name as ticket_name')
                    ->where('ticket_attendees.transaction_id', $transaction->id)
                    ->get();

                // Nama Event
                $eventTitle = DB::table('events')->where('id', $transaction->event_id)->value('title') ?? 'Event';

                // ✅ Kirim WA ke tiap peserta
                foreach ($attendees as $guest) {
                if (!$guest->phone_number) continue;

                $phone = preg_replace('/^0/', '62', $guest->phone_number);

                $message =
                    "*Tiket Berhasil ✅*\n\n" .
                    "Halo *{$guest->name}*,\n" .
                    "Terimakasih telah membeli tiket *{$eventTitle}*.\n\n" .
                    "🎫 *Jenis Tiket:* {$guest->ticket_name}\n" .
                    "📩 Tiket anda juga kami kirim ke email:\n{$transaction->email}\n\n" .
                    "Sampai jumpa di acara! 🎉";

                $this->sendWhatsapp($phone, $message);

                // PDF yang sudah otomatis tersimpan dari Mailable
                // $pdfPath = base_path('public_html/tickets/ticket_' . $transaction->kode_unik . '.pdf');

                // if (file_exists($pdfPath)) {

                    // 1️⃣ Kirim pesan utama dulu


                    // // 2️⃣ Tunggu sebentar agar WA siap menerima file
                    // sleep(5);

                    // // 3️⃣ Kirim PDF
                    // $pdfCaption =
                    //     "*Tiket Berhasil Diunggah 🎫*\n\n" .
                    //     "Berikut adalah tiket Anda dalam bentuk PDF.\n" .
                    //     "Sampai jumpa di acara! 🎉";

                    // $this->sendWhatsappPDF($phone, $pdfCaption, $pdfPath);

                // } else {

                //     // fallback
                //     $this->sendWhatsapp($phone, $message);
                //     Log::warning("PDF tidak ditemukan: " . $pdfPath);
                // }

            }

                Log::info('✅ Ticket transaction marked as PAID', [
                    'transaction_id' => $transaction->id,
                ]);
            }

            elseif (in_array($status, ['deny', 'cancel', 'expire'])) {

                $transaction->update(['payment_status' => 'failed']);

                $attendees = DB::table('ticket_attendees')->where('transaction_id', $transaction->id)->get();
                foreach ($attendees as $attendee) {
                    DB::table('tickets')->where('id', $attendee->ticket_id)->increment('stock', 1);
                }

                Log::info('⚠️ Transaksi gagal, stok tiket dikembalikan');
            }

            elseif ($status === 'pending') {
                $transaction->update(['payment_status' => 'pending']);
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
            } 
            elseif (in_array($status, ['deny', 'cancel', 'expire'])) {
                $merch->update(['payment_status' => 'failed']);
            } 
            elseif ($status === 'pending') {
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
            Log::info('Ticket email sent successfully', ['transaction_id' => $transaction->id]);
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
