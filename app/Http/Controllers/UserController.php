<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    /**
     * Menampilkan daftar user
     */
    public function index()
    {
        return view('user.index', [
            "title" => "Data Pengguna",
            "data" => User::all()
        ]);
    }

    /**
     * Menyimpan data user baru ke database
     */
    public function store(Request $request): RedirectResponse
    {
        // Validasi input dari form
        $request->validate([
            "name" => "required",
            "email" => "required|email:dns",
            "password" => "required"
        ]);

        // Enkripsi password sebelum disimpan
        $password = Hash::make($request->password);

        // Gabungkan password yang sudah di-hash ke dalam request
        $request->merge([
            "password" => $password
        ]);

        // Simpan ke tabel users
        User::create($request->all());

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('pengguna.index')->with('success', 'Data User Berhasil Ditambahkan');
    }
}