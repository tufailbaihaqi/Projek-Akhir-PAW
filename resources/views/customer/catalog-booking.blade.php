<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PEMON Barbershop - Katalog &amp; Booking Layanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased min-h-screen flex flex-col">
    <!-- Navbar -->
    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-10">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-[#133B2C] text-white font-bold flex items-center justify-center">P</div>
                <div>
                    <span class="font-extrabold text-base tracking-tight text-slate-900">PEMON</span>
                    <span class="text-xs text-emerald-700 font-bold ml-1.5">BARBERSHOP</span>
                </div>
            </div>
            <div class="flex items-center gap-3">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold px-3.5 py-2 rounded-xl bg-emerald-50 text-emerald-800">Panel Admin</a>
                    @endif
                        <a href="{{ route('customer.home') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">Beranda</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">Masuk</a>
                    <a href="{{ route('register') }}" class="text-xs font-semibold px-4 py-2 rounded-xl bg-[#133B2C] text-white hover:bg-[#0D2B20]">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-8 flex-1 w-full">
        @if (session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-800 font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Fitur 2: Katalog Layanan (2 Kolom Kiri) -->
            <div class="lg:col-span-2">
                <div class="mb-5">
                    <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">KATALOG LAYANAN</span>
                    <h1 class="text-2xl font-bold text-slate-900 mt-2">Pilih Layanan Perawatan Rambut</h1>
                    <p class="text-sm text-slate-500">Pilih layanan terbaik sesuai kebutuhan Anda sebelum menentukan jadwal kedatangan.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse ($services as $service)
                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex flex-col justify-between hover:border-[#133B2C] transition">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="font-bold text-base text-slate-900">{{ $service->name }}</h3>
                                    <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600">{{ $service->duration_minutes }} mnt</span>
                                </div>
                                <p class="text-xs text-slate-500 mt-2 leading-relaxed">{{ $service->description }}</p>
                            </div>
                            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-base font-extrabold text-[#133B2C]">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                                <button type="button" onclick="document.getElementById('service_select').value='{{ $service->id }}'"
                                        class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-800 hover:bg-[#133B2C] hover:text-white transition">
                                    Pilih Layanan
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-400">
                            Katalog layanan belum tersedia. Silakan tambahkan layanan melalui Panel Admin.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Fitur 3: Form Booking Layanan (1 Kolom Kanan) -->
            <div>
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm sticky top-24">
                    <h2 class="text-lg font-bold text-slate-900">Reservasi Jadwal</h2>
                    <p class="text-xs text-slate-500 mt-0.5 mb-5">Lengkapi data pemesanan dan pilih jam yang tersedia.</p>

                    <!-- Filter Cek Tanggal Slot -->
                    <form method="GET" action="{{ route('customer.catalog') }}" class="mb-4">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">CEK TANGGAL KEDATANGAN</label>
                        <input type="date" name="date" value="{{ $selectedDate }}" min="{{ now()->toDateString() }}" onchange="this.form.submit()"
                               class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2 text-sm font-semibold focus:border-[#133B2C] focus:outline-none">
                    </form>

                    <form action="{{ route('customer.booking.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="booking_date" value="{{ $selectedDate }}">

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">LAYANAN DIPILIH *</label>
                            <select id="service_select" name="service_id" required
                                    class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-sm focus:bg-white focus:border-[#133B2C] focus:outline-none">
                                <option value="">-- Pilih Layanan --</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}">{{ $service->name }} (Rp {{ number_format($service->price, 0, ',', '.') }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">SLOT JAM TERSEDIA ({{ $selectedDate }}) *</label>
                            <div class="grid grid-cols-3 gap-2">
                                @foreach ($allSlots as $slot)
                                    @php $isBooked = in_array($slot, $bookedSlots); @endphp
                                    <label class="cursor-pointer">
                                        <input type="radio" name="time_slot" value="{{ $slot }}" class="peer sr-only" @disabled($isBooked) required>
                                        <div class="text-center py-2 rounded-xl border text-xs font-semibold transition
                                            {{ $isBooked
                                                ? 'bg-slate-100 text-slate-300 border-slate-100 cursor-not-allowed line-through'
                                                : 'bg-slate-50 text-slate-700 border-slate-200 peer-checked:bg-[#133B2C] peer-checked:text-white peer-checked:border-[#133B2C]' }}">
                                            {{ $slot }}
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">NAMA PEMESAN *</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" placeholder="Nama lengkap Anda" required
                                   class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-sm focus:bg-white focus:border-[#133B2C] focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">NOMOR WHATSAPP *</label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone', auth()->user()->phone ?? '') }}" placeholder="081234567890" required
                                   class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-sm focus:bg-white focus:border-[#133B2C] focus:outline-none">
                        </div>

                        <button type="submit" class="w-full bg-[#133B2C] hover:bg-[#0D2B20] text-white font-semibold text-sm py-3 rounded-xl transition shadow-sm">
                            Konfirmasi Booking &rarr;
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <footer class="text-center text-xs text-slate-400 py-6 border-t border-slate-200/60 bg-white mt-12">
        &copy; 2026 PEMON Barbershop. All rights reserved.
    </footer>
</body>
</html>
