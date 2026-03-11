@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <!-- Breadcrumb -->
    <div class="mb-4 text-sm text-gray-600">
        <a href="{{ route('admin.products.index') }}" class="text-blue-600">Dashboard</a> /
        <span class="font-semibold">Produk</span>
    </div>

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Daftar Produk</h2>
        <a href="{{ route('admin.products.create') }}"
           class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md">
            + Tambah Produk
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Search Box -->
    <div class="mb-4">
        <input type="text"
               id="searchInput"
               placeholder="Cari produk..."
               class="w-full md:w-64 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-200">
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Produk</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($products as $index => $product)
                <tr class="product-row">
                    <td class="px-6 py-4 whitespace-nowrap">{{ $products->firstItem() + $index }}</td>
                    <td class="px-6 py-4 whitespace-nowrap product-name">{{ $product->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap space-x-2">
                        <a href="{{ route('admin.products.edit', $product) }}"
                           class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-md text-sm inline-block">
                            Update
                        </a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-sm"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                        Belum ada produk. Silakan tambah produk baru.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="px-6 py-4">
            {{ $products->links() }}
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('#searchInput').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('.product-row').filter(function() {
            $(this).toggle($(this).find('.product-name').text().toLowerCase().indexOf(value) > -1)
        });
    });
});
</script>
@endpush
@endsection
