<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Order_detail;
use App\Models\Product;
use Carbon\Carbon;

class LaporanController extends Controller
{
    // 1. Laporan Stok Produk
    public function produk()
    {
        $product = Product::all();
        return view('laporan.produk', [
            'title' => 'Laporan Produk',
            'data' => $product
        ]);
    }

    // 2. Laporan Transaksi Harian
    public function harian()
    {
        // Mengambil transaksi yang dibuat hari ini (14 May 2026)
        $data = Order::whereDate('created_at', Carbon::today())->get();
        
        return view('laporan.transaksi', [
            'title' => 'Laporan Harian',
            'subtitle' => 'Transaksi Hari Ini (' . Carbon::today()->format('d M Y') . ')',
            'data' => $data
        ]);
    }

    // 3. Laporan Transaksi Bulanan
    public function bulanan()
    {
        $data = Order::whereMonth('created_at', Carbon::now()->month)
                     ->whereYear('created_at', Carbon::now()->year)->get();
                     
        return view('laporan.transaksi', [
            'title' => 'Laporan Bulanan',
            'subtitle' => 'Transaksi Bulan Ini (' . Carbon::now()->format('F Y') . ')',
            'data' => $data
        ]);
    }

    // 4. Laporan Transaksi Tahunan
    public function tahunan()
    {
        $data = Order::whereYear('created_at', Carbon::now()->year)->get();
        
        return view('laporan.transaksi', [
            'title' => 'Laporan Tahunan',
            'subtitle' => 'Transaksi Tahun Ini (' . Carbon::now()->year . ')',
            'data' => $data
        ]);
    }
}