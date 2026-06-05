<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Customer;
use App\Models\Order; // Ditambahkan
use Illuminate\Support\Facades\Auth; // Ditambahkan

class Penjualan extends Component
{
    public $customer_id;

    public function render()
    {
        return view('livewire.penjualan', [
            'data' => Customer::orderBy('id', 'desc')->get()
        ]);
    }

    public function store()
    {
        $this->validate([
            'customer_id' => 'required'
        ]);

        Order::create([
            'invoice' => $this->invoice(),
            'customer_id' => $this->customer_id,
            'user_id' => Auth::user()->id,
            'total' => 0 // Diubah menjadi integer (opsional, tergantung tipe data migrasi Anda)
        ]);

        $this->customer_id = null;

        return redirect()->to('order');
    }

    public function invoice()
    {
        $order = Order::orderBy('created_at', 'DESC')->first();

        if ($order) {
            $explode = explode('-', $order->invoice);
            // Memberikan tanda kurung agar operasi matematika berjalan dengan benar
            return 'INV-' . ($explode[1] + 1);
        }

        return 'INV-1';
    }
}