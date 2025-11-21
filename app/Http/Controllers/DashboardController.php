<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\TicketAttendee;
use App\Models\Event;
use Carbon\Carbon;


class DashboardController extends Controller
{
    public function absensi(Request $request)
    {
        $attendees = TicketAttendee::with(['transaction.event'])
            ->whereHas('transaction', function ($tq) {
                $tq->where('payment_status', 'paid');
            })
            ->when($request->event_id, fn($q) =>
                $q->whereHas('transaction.event', fn($q2) => $q2->where('id', $request->event_id))
            )
            ->when($request->search, function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($sub) use ($search) {
                    $sub->where('ticket_attendees.name', 'like', "%{$search}%")
                        ->orWhere('ticket_attendees.phone_number', 'like', "%{$search}%")
                        ->orWhereHas('transaction', function ($tq) use ($search) {
                            $tq->where('email', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->status, function ($q) use ($request) {
                if ($request->status === 'sudah') {
                    $q->whereHas('transaction', fn($tq) => $tq->where('is_registered', true));
                } elseif ($request->status === 'belum') {
                    $q->where(function ($sub) {
                        $sub->whereDoesntHave('transaction')
                            ->orWhereHas('transaction', fn($tq) => $tq->where('is_registered', false));
                    });
                }
            })
            ->select('ticket_attendees.*')
            ->get();

        $events = Event::all();

        return view('admin.admin-absensi', [
            'attendees' => $attendees,
            'events' => $events,
            'search' => $request->search,
            'status_absen' => $request->status_absen,
            'event_id' => $request->event_id,
        ]);
    }

    // Halaman Dashboard - Rekapan & Statistik
    public function index(Request $request)
    {
        // Total pembayaran paid
        $totalPaidAmount = Transaction::where('payment_status', 'paid')->sum('total_amount');

        // Total count paid & unpaid
        $totalPaidCount = Transaction::where('payment_status', 'paid')->count();
        $totalUnpaidCount = Transaction::where('payment_status', 'unpaid')->count();

        // Total tiket terjual
        $totalTicketsSold = TicketAttendee::whereHas('transaction', function($q) {
            $q->where('payment_status', 'paid');
        })->count();

        // Ambil semua event untuk dropdown
        $events = Event::orderBy('title', 'asc')->get();

        // Data untuk grafik penjualan per bulan (6 bulan terakhir)
        $salesChart = $this->getSalesChartData();

        // Top 5 event berdasarkan penjualan
        $topEvents = $this->getTopEvents();

        
        // Event yang sedang berjalan (misal: berdasarkan tanggal)
// Event yang sedang atau akan berlangsung (berdasarkan kolom `date`)
$runningEvents = Event::whereDate('date', '>=', now())
    ->withCount(['transactions as tickets_sold' => function ($q) {
        $q->where('payment_status', 'paid');
    }])
    ->withSum(['transactions as revenue' => function ($q) {
        $q->where('payment_status', 'paid');
    }], 'total_amount')
    ->orderBy('date', 'asc')
    ->get();




        return view('admin.admin-dashboard', compact(
            'totalPaidAmount',
            'totalPaidCount',
            'totalUnpaidCount',
            'totalTicketsSold',
            'events',
            'salesChart',
            'topEvents',
            'runningEvents' // ✅ kirim ke blade
        ));

    }

    // Halaman Transaksi - Daftar Transaksi
public function transaksi(Request $request)
{
    // Ambil data transaksi yang sudah terfilter
    $transactions = $this->getAllTransactionData($request);

    // ✅ Hitung ulang total paid & unpaid berdasarkan transaksi yang sedang difilter
    $totalPaidCount = $transactions->where('payment_status', 'paid')->count();
    $totalUnpaidCount = $transactions->where('payment_status', 'unpaid')->count();

    // ✅ Total uang masuk mengikuti filter (hanya paid)
    $totalPaidAmount = $transactions->where('payment_status', 'paid')->sum('total_amount');

    // Ambil semua event untuk dropdown
    $events = Event::orderBy('title', 'asc')->get();

    return view('admin.admin-transaksi', compact(
        'transactions',
        'events',
        'totalPaidCount',
        'totalUnpaidCount',
        'totalPaidAmount' // ← Jangan lupa dikirim ke view
    ));
}


    public function getAllTransactionData(Request $request)
    {
        $sortBy = $request->input('sort_by');
        $allowedSorts = ['email', 'payment_status', 'checkout_time', 'event_title', 'name'];

        $transactions = Transaction::with(['attendees', 'event'])
            // Filter berdasarkan event
            ->when($request->event_id, fn($q) =>
                $q->where('event_id', $request->event_id)
            )

            // Filter berdasarkan status pembayaran
            ->when($request->payment_status, fn($q) =>
                $q->where('payment_status', $request->payment_status)
            )

            // Pencarian berdasarkan email atau nama attendee
            ->when($request->q, function ($q) use ($request) {
                $q->where(function ($query) use ($request) {
                    $query->where('email', 'like', '%' . $request->q . '%')
                        ->orWhereHas('attendees', fn($q2) =>
                            $q2->where('name', 'like', '%' . $request->q . '%')
                        );
                });
            })

            // Filter berdasarkan rentang tanggal checkout
            ->when($request->start_date && $request->end_date, function ($q) use ($request) {
                $q->whereBetween('checkout_time', [
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59'
                ]);
            });

        // Sorting
        if ($sortBy && in_array($sortBy, $allowedSorts)) {
            if ($sortBy === 'event_title') {
                $transactions->join('events', 'transactions.event_id', '=', 'events.id')
                    ->addSelect('transactions.*')
                    ->orderBy('events.title', 'asc');
            } elseif ($sortBy !== 'name') {
                $transactions->orderBy($sortBy, 'asc');
            }
        }

        $transactions = $transactions->get();

        // Sorting manual untuk nama attendee
        if ($sortBy === 'name') {
            $transactions = $transactions->sortBy(function ($transaction) {
                return optional($transaction->attendees->first())->name;
            })->values();
        }

        return $transactions;
    }

    // Helper: Data grafik penjualan per bulan
    private function getSalesChartData()
    {
        $months = [];
        $amounts = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->format('M Y');
            
            $amount = Transaction::where('payment_status', 'paid')
                ->whereYear('paid_time', $date->year)
                ->whereMonth('paid_time', $date->month)
                ->sum('total_amount');
                
            $amounts[] = $amount;
        }

        return [
            'labels' => $months,
            'data' => $amounts
        ];
    }

    // Helper: Top 5 event berdasarkan penjualan
    private function getTopEvents()
    {
        return Event::withCount(['transactions' => function($q) {
            $q->where('payment_status', 'paid');
        }])
        ->withSum(['transactions' => function($q) {
            $q->where('payment_status', 'paid');
        }], 'total_amount')
        ->orderByDesc('transactions_sum_total_amount')
        ->limit(5)
        ->get();
    }

    public function exportPDF(Request $request)
    {
        $transactions = $this->getAllTransactionData($request);
        $totalPaidAmount = $transactions->where('payment_status', 'paid')->sum('total_amount');

        $pdf = Pdf::loadView('admin.export-pdf', compact('transactions', 'totalPaidAmount'));
        return $pdf->download('transactions.pdf');
    }

    public function exportSimpleExcel(Request $request): StreamedResponse
    {
        $transactions = $this->getAllTransactionData($request);
        $totalPaidAmount = $transactions->where('payment_status', 'paid')->sum('total_amount');

        return response()->streamDownload(function () use ($transactions, $totalPaidAmount) {
            $writer = SimpleExcelWriter::streamDownload('transactions.xlsx');

            // Header
            $writer->addRow([
                'Email', 'Name', 'Phone Number', 'Checkout Time', 'Paid Time', 'Payment Status', 'Total Amount'
            ]);

            foreach ($transactions as $transaction) {
                if ($transaction->attendees->isEmpty()) {
                    $writer->addRow([
                        $transaction->email,
                        '-',
                        '-',
                        $transaction->checkout_time,
                        $transaction->paid_time ?? '-',
                        $transaction->payment_status,
                        $transaction->total_amount,
                    ]);
                } else {
                    foreach ($transaction->attendees as $attendee) {
                        $writer->addRow([
                            $transaction->email,
                            $attendee->name,
                            $attendee->phone_number,
                            $transaction->checkout_time,
                            $transaction->paid_time ?? '-',
                            $transaction->payment_status,
                            $transaction->total_amount,
                        ]);
                    }
                }
            }

            // Tambahkan total di akhir
            $writer->addRow([
                '', '', '', '', '', 'Total Paid',
                $totalPaidAmount,
            ]);

            $writer->close();
        }, 'transactions.xlsx');
        
    } 

    public function regenerateQR($id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return back()->with('error', 'Transaksi tidak ditemukan.');
        }

        try {
            app(\App\Http\Controllers\WebhookController::class)->generateTicketQRCode($transaction);
            return back()->with('success', 'QR Code untuk transaksi #'.$transaction->id.' berhasil digenerate ulang.');
        } catch (\Exception $e) {
            \Log::error('Gagal generate ulang QR: '.$e->getMessage());
            return back()->with('error', 'Gagal generate ulang QR.');
        }
    }

    public function regenerateAllQR()
    {
        $transactions = Transaction::where('payment_status', 'paid')->get();
        $success = 0;
        $failed = 0;

        foreach ($transactions as $transaction) {
            try {
                app(\App\Http\Controllers\WebhookController::class)->generateTicketQRCode($transaction);
                $success++;
            } catch (\Exception $e) {
                \Log::error("Gagal regenerate QR untuk transaksi ID {$transaction->id}: " . $e->getMessage());
                $failed++;
            }
        }

        return redirect()
            ->route('admin.transaksi')
            ->with('success', "QR Code berhasil diregenerate ulang. Sukses: {$success}, Gagal: {$failed}");
    }
}