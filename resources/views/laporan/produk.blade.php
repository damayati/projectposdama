@extends('layouts.template')

@section('konten')
<div class="col-12">
    <div class="card">
        <div class="card-header bg-primary">
            <h3 class="card-title text-white">Laporan Stok Produk</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered table-striped m-0">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok Saat Ini</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->name }}</td>
                        <td>Rp. {{ number_format($item->price) }}</td>
                        <td>{{ $item->stock }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection