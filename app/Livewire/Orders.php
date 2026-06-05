<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use App\Models\Product;
use App\Models\Order_detail;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect; // Tambahkan ini untuk fungsi redirect

class Orders extends Component
{
    // Properti class
    public $customer_id;
    public $total;
    public $order_id;
    public $product_id;
    public $qty = 1;
    public $uang;
    public $kembali;

    // Fungsi render
    public function render()
    {
        $order = Order::select('*')
            ->where('user_id', '=', Auth::user()->id)
            ->orderBy('id', 'desc')
            ->first();

        if ($order) {
            $this->total = $order->total;
            $this->kembali = (int)$this->uang - (int)$this->total;
            $this->order_id = $order->id;

            return view('livewire.orders')
                ->with("data", $order)
                ->with("dataProduk", Product::where('stock', '>', '0')->get())
                ->with("dataOrderDetail", Order_detail::where('order_id', '=', $order->id)->get());
        }

        return view('livewire.orders')
            ->with("data", null)
            ->with("dataProduk", Product::where('stock', '>', '0')->get())
            ->with("dataOrderDetail", []);
    }

    // Fungsi simpan barang ke keranjang
    public function store()
    {
        $this->validate([
            'product_id' => 'required',
            'qty' => 'required|integer|min:1'
        ]);

        $order = Order::where('user_id', '=', Auth::user()->id)
            ->orderBy('id', 'desc')
            ->first();

        $this->order_id = $order->id;

        $produk = Product::where('id', '=', $this->product_id)->first();
        $harga = $produk->price;

        Order_detail::create([
            'order_id' => $this->order_id,
            'product_id' => $this->product_id,
            'qty' => $this->qty,
            'price' => $harga
        ]);

        $total = $order->total + ($harga * $this->qty);

        Order::where('id', '=', $this->order_id)->update([
            'total' => $total
        ]);

        $this->product_id = NULL;
        $this->qty = 1;
    }

    // Fungsi hapus barang dari keranjang
    public function delete($order_detail_id)
    {
        $order_detail = Order_detail::find($order_detail_id);
        if ($order_detail) {
            $order_detail->delete();
        }

        $order_details = Order_detail::where('order_id', '=', $this->order_id)->get();
        
        $total = 0;
        foreach($order_details as $od){
            $total += $od->qty * $od->price;
        }

        try {
            Order::where('id', '=', $this->order_id)->update([
                'total' => $total
            ]);
        } catch(\Exception $e) {
            dd($e);
        }
    }

    // Fungsi Cetak (Sesuai Gambar Modul)
    public function receipt($id)
    {
        // 1. Ambil detail order untuk update stok
        $order_detail = Order_detail::select('*')->where('order_id', '=', $id)->get();

        foreach ($order_detail as $od) {
            // Hitung stok lama (menggunakan sum agar akurat)
            $stocklama = Product::where('id', '=', $od->product_id)->sum('stock');
            $stock = $stocklama - $od->qty;

            try {
                // Update stok produk
                Product::where('id', '=', $od->product_id)->update([
                    'stock' => $stock
                ]);
            } catch (Exception $e) {
                dd($e);
            }
        }

        // 2. Redirect ke route cetak dengan membawa ID order
        return Redirect::route('cetakReceipt', ['id' => $id]);
    }
}