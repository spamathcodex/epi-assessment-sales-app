<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sales App')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gray-100">
    @auth
    {{-- Navbar hanya tampil jika user LOGIN --}}
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-semibold">Sales App</h1>
                </div>

                <!-- Navigation Links -->
                <div class="flex items-center space-x-4">
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.products.index') }}"
                           class="{{ request()->routeIs('admin.products*') ? 'text-blue-600 font-semibold' : 'text-gray-700' }} hover:text-blue-600">
                            Produk
                        </a>
                        <a href="{{ route('admin.transactions.index') }}"
                           class="{{ request()->routeIs('admin.transactions*') ? 'text-blue-600 font-semibold' : 'text-gray-700' }} hover:text-blue-600">
                            Transaksi
                        </a>
                    @else
                        <a href="{{ route('customer.transactions.index') }}"
                           class="{{ request()->routeIs('customer.transactions*') ? 'text-blue-600 font-semibold' : 'text-gray-700' }} hover:text-blue-600">
                            Transaksi Saya
                        </a>
                    @endif
                </div>

                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">{{ Auth::user()->name }} ({{ Auth::user()->role }})</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md text-sm">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
    @endauth

    <main class="py-6">
        {{-- Tampilkan error/success messages --}}
        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 mb-4">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 mb-4">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
