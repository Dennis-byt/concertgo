<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserTransactionController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil transaksi berdasarkan email user login
        $transactions = DB::table('transactions')
            ->join('events', 'transactions.event_id', '=', 'events.id')
            ->select(
                'transactions.id',
                'transactions.kode_unik',
                'transactions.payment_status',
                'transactions.total_amount',
                'transactions.created_at',
                'events.title as event_name',
                'events.date as event_date'
            )
            ->where('transactions.email', $user->email)
            ->orderBy('transactions.created_at', 'desc')
            ->get();

        return view('user.transactions', compact('transactions'));
    }
}
