@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold mb-6">Detail Transaksi</h2>

        <div class="bg-gray-50 p-4 rounded-lg mb-6">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Nama Customer</p>
                    <p class="font-semibold">{{ $transaction->user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total Quantity</p>
                    <p class="font-semibold">{{ $transaction->total_quantity }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total Transaksi</p>
                    <p class="font-semibold">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Tanggal Transaksi</p>
                    <p class="font-semibold">{{ $transaction->formatted_date }}</p>
                </div>
            </div>
        </div>

        <h3 class="text-lg font-semibold mb-4">Daftar Produk</h3>

        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama Produk</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($transaction->items as $index => $item)
                <tr>
                    <td class="px-4 py-2">{{ $index + 1 }}</td>
                    <td class="px-4 py-2">{{ $item->product->name }}</td>
                    <td class="px-4 py-2">Rp {{ number_format($item->price_at_time, 0, ',', '.') }}</td>
                    <td class="px-4 py-2">{{ $item->quantity }}</td>
                    <td class="px-4 py-2">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-6">
            <a href="{{ route('customer.transactions.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection
