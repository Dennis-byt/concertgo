<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;


class TicketWithPDF extends Mailable
{
    use Queueable, SerializesModels;

    public $transaction;

    public function __construct(Transaction $transaction)
    {
        $this->transaction = $transaction;
    }

public function build()
{
    $pdf = Pdf::loadView('admin.export-qr', ['guest' => $this->transaction]);

    // === SIMPAN PDF ===
    $pdfPath = base_path('public_html/tickets');
    if (!File::exists($pdfPath)) {
        File::makeDirectory($pdfPath, 0755, true);
    }

    $fileName = 'ticket_' . $this->transaction->kode_unik . '.pdf';
    $fullPath = $pdfPath . '/' . $fileName;

    // Save PDF fisik
    $pdf->save($fullPath);

    return $this->subject('E-Ticket Anda: ' . ($this->transaction->event->title ?? 'Event'))
        ->markdown('emails.ticket', [
            'transaction' => $this->transaction,
            'event' => $this->transaction->event,
            'buyerName' => $this->transaction->attendees->first()->name ?? $this->transaction->email,
        ])
        ->attach($fullPath, [
            'as' => $fileName,
            'mime' => 'application/pdf',
        ]);
}


}
