<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Order_detail;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CetakController extends Controller
{
    public function receipt(Request $request): View
    {
        // Ambil ID dari URL (?id=...)
        $id = $request->id;

        // Cari data order, kalau tidak ada akan muncul error 404
        $order = Order::findOrFail($id);
        $orderDetail = Order_detail::where('order_id', $id)->get();

        return view('penjualan.receipt')->with([
            'dataOrder' => $order,
            'dataOrderDetail' => $orderDetail
        ]);
    }
}