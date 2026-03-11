@extends('layouts.app')

@section('title', 'Buat Transaksi Baru')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold mb-6">Buat Transaksi Baru</h2>

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form id="transactionForm" action="{{ route('customer.transactions.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <h3 class="text-lg font-semibold mb-4">Daftar Produk</h3>

                <div class="grid grid-cols-1 gap-4">
                    @foreach($products as $product)
                    <div class="border rounded-lg p-4">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                            <div class="mb-2 md:mb-0">
                                <h4 class="font-semibold">{{ $product->name }}</h4>
                                <p class="text-gray-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="w-32">
                                    <label class="block text-sm text-gray-600 mb-1">Quantity</label>
                                    <input type="number"
                                           name="quantities[{{ $product->id }}]"
                                           class="quantity-input w-full border border-gray-300 rounded-md px-3 py-2"
                                           min="0"
                                           value="0"
                                           data-price="{{ $product->price }}">
                                </div>
                                <div class="w-32">
                                    <label class="block text-sm text-gray-600 mb-1">Subtotal</label>
                                    <span class="subtotal block py-2">Rp 0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg mb-6">
                <div class="flex justify-between items-center">
                    <span class="text-lg font-semibold">Total:</span>
                    <span id="grandTotal" class="text-2xl font-bold text-green-600">Rp 0</span>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <button type="submit"
                        class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-md">
                    Buat Transaksi
                </button>
                <a href="{{ route('customer.transactions.index') }}"
                   class="text-gray-600 hover:text-gray-800">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    function calculateTotals() {
        let grandTotal = 0;

        $('.quantity-input').each(function() {
            const quantity = parseInt($(this).val()) || 0;
            const price = parseFloat($(this).data('price'));
            const subtotal = quantity * price;

            // Update subtotal display
            $(this).closest('.flex').find('.subtotal').text('Rp ' + formatNumber(subtotal));

            grandTotal += subtotal;
        });

        $('#grandTotal').text('Rp ' + formatNumber(grandTotal));
    }

    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Calculate on input change
    $('.quantity-input').on('input', calculateTotals);

    // Initial calculation
    calculateTotals();
});
</script>
@endpush
@endsection
