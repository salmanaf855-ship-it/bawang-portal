<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Price;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            [
                'label' => 'Produk Aktif',
                'value' => Product::active()->count(),
                'icon'  => '🧅',
                'hint'  => 'Bawang merah, benih',
            ],
            [
                'label' => 'Harga Aktif',
                'value' => Price::active()->count(),
                'icon'  => '💰',
                'hint'  => 'Produk terdaftar',
            ],
            [
                'label' => 'Pesan Masuk',
                'value' => Message::unread()->count(),
                'icon'  => '💬',
                'hint'  => 'Belum dibaca',
            ],
            [
                'label' => 'Total Pesan',
                'value' => Message::count(),
                'icon'  => '📬',
                'hint'  => 'Semua pesan',
            ],
        ];

        $recentMessages = Message::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentMessages'));
    }
}
