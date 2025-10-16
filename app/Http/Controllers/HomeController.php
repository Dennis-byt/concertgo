<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Product;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // 🔍 Cari event berdasarkan judul atau lokasi
        $events = Event::with(['tickets' => function ($q) {
                $q->orderBy('price', 'asc');
            }])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->orderBy('date')
            ->get();

        // Ambil data lain (kalau masih digunakan)
        $tickets = Product::where('type', 'ticket')->get();
        $merchandise = Product::where('type', 'merch')->get();

        return view('home', compact('events', 'tickets', 'merchandise'));
    }
}
