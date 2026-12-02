<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - PEMON Barbershop</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased min-h-screen flex flex-col">
    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-10">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-[#133B2C] text-white font-bold flex items-center justify-center">P</div>
                <div>
                    <span class="font-extrabold text-base tracking-tight text-slate-900">PEMON</span>
                    <span class="text-xs text-emerald-700 font-bold ml-1.5">BARBERSHOP</span>
                </div>
            </div>
            <nav class="flex items-center gap-5 text-sm font-medium">
                <a href="{{ route('customer.home') }}" class="text-[#133B2C] font-bold">Beranda</a>
                <a href="{{ route('customer.catalog') }}" class="text-slate-600 hover:text-slate-900">Layanan &amp; Booking</a>
                <a href="{{ route('profile.edit') }}" class="text-slate-600 hover:text-slate-900">Profil</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Keluar</button>
                </form>
            </nav>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-8 flex-1 w-full space-y-8">
        <section class="bg-[#133B2C] text-white rounded-3xl p-8 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <span class="bg-white/15 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">BERANDA PELANGGAN</span>
                <h1 class="text-2xl md:text-3xl font-bold mt-3">Halo, {{ $user->name }}!</h1>
                <p class="text-sm text-emerald-100 mt-1">Siap tampil rapi? Pilih layanan dan jadwal yang paling cocok untukmu.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('customer.catalog') }}"
                   class="text-sm font-semibold px-5 py-2.5 rounded-xl bg-white text-[#133B2C] hover:bg-emerald-50 transition">Booking Sekarang</a>
                <a href="{{ route('profile.edit') }}"
                   class="text-sm font-semibold px-5 py-2.5 rounded-xl border border-white/40 hover:bg-white/10 transition">Profil Saya</a>
            </div>
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Reservasi Mendatang</div>
                <div class="text-3xl font-extrabold text-slate-900 mt-1">{{ $upcomingBookings->count() }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Reservasi Saya</div>
                <div class="text-3xl font-extrabold text-slate-900 mt-1">{{ $totalBookings }}</div>
            </div>
        </section>

        <section>
            <h2 class="text-lg font-bold text-slate-900 mb-3">Jadwal Reservasi Saya</h2>
            <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden">
                @if ($upcomingBookings->isEmpty())
                    <div class="p-8 text-center text-sm text-slate-400">
                        Kamu belum punya reservasi mendatang.
                        <a href="{{ route('customer.catalog') }}" class="text-[#133B2C] font-semibold underline">Buat booking pertamamu</a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="text-left px-5 py-3">Layanan</th>
                                    <th class="text-left px-5 py-3">Tanggal</th>
                                    <th class="text-left px-5 py-3">Jam</th>
                                    <th class="text-left px-5 py-3">Harga</th>
                                    <th class="text-left px-5 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($upcomingBookings as $booking)
                                    <tr>
                                        <td class="px-5 py-3 font-semibold text-slate-900">{{ $booking->service->name ?? '-' }}</td>
                                        <td class="px-5 py-3">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</td>
                                        <td class="px-5 py-3">{{ $booking->time_slot }}</td>
                                        <td class="px-5 py-3">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                        <td class="px-5 py-3">
                                            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg
                                                {{ $booking->status === 'confirmed' ? 'bg-emerald-50 text-emerald-800' : 'bg-amber-50 text-amber-800' }}">
                                                {{ ['pending' => 'Menunggu', 'confirmed' => 'Terkonfirmasi'][$booking->status] ?? ucfirst($booking->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </section>

        <section>
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-lg font-bold text-slate-900">Layanan Unggulan</h2>
                <a href="{{ route('customer.catalog') }}" class="text-xs font-semibold text-[#133B2C] hover:underline">Lihat semua &rarr;</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @forelse ($featuredServices as $service)
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="font-bold text-base text-slate-900">{{ $service->name }}</h3>
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600">{{ $service->duration_minutes }} mnt</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-2 leading-relaxed">{{ $service->description }}</p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-base font-extrabold text-[#133B2C]">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                            <a href="{{ route('customer.catalog') }}" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-800 hover:bg-[#133B2C] hover:text-white transition">Booking</a>
                        </div>
                    </div>
                @empty
                    <div class="md:col-span-3 bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-400">
                        Layanan belum tersedia.
                    </div>
                @endforelse
            </div>
        </section>
    </main>

    <footer class="text-center text-xs text-slate-400 py-6 border-t border-slate-200/60 bg-white mt-12">
        &copy; 2026 PEMON Barbershop. All rights reserved.
    </footer>
</body>
</html>
