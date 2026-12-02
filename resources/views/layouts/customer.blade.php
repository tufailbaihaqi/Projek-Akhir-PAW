<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Akun') - PEMON Barbershop</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased min-h-screen">
<header class="bg-white border-b border-slate-200/80">
    <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="{{ route('customer.home') }}" class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-[#133B2C] text-white font-bold flex items-center justify-center">P</div>
            <span class="font-extrabold text-slate-900">PEMON</span>
            <span class="text-xs font-semibold text-emerald-700">BARBERSHOP</span>
        </a>
        <nav class="flex items-center gap-6 text-sm font-medium">
            <a href="{{ route('customer.home') }}"
               class="{{ request()->routeIs('customer.home') ? 'text-slate-900 font-bold' : 'text-slate-600 hover:text-slate-900' }}">Beranda</a>
            <a href="{{ route('customer.catalog') }}"
               class="{{ request()->routeIs('customer.catalog') ? 'text-slate-900 font-bold' : 'text-slate-600 hover:text-slate-900' }}">Layanan & Booking</a>
            <a href="{{ route('profile.edit') }}"
               class="{{ request()->routeIs('profile.*') ? 'text-slate-900 font-bold' : 'text-slate-600 hover:text-slate-900' }}">Profil</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-red-600 font-semibold">Keluar</button>
            </form>
        </nav>
    </div>
</header>

<main class="max-w-4xl mx-auto px-6 py-8">
    @if (session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif
    @yield('content')
</main>
</body>
</html>