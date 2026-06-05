@extends('layouts.template')

@section('konten')
<div class="col-12">
    <div class="card">
        <div class="card-header bg-success">
            <h3 class="card-title text-white">{{ $subtitle }}</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered table-striped m-0">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Invoice</th>
                        <th>Total Transaksi</th>
                        <th>Tanggal Penjualan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->invoice }}</td>
                        <td>Rp. {{ number_format($item->total) }}</td>
                        <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted p-4">Belum ada data transaksi untuk periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection