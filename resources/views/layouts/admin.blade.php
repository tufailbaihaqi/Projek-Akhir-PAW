<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Administration Portal') - PEMON Barbershop</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased">
<div class="min-h-screen flex">
    <!-- Sidebar Kiri -->
    <aside class="w-64 bg-white border-r border-slate-200/80 flex flex-col justify-between p-5 shrink-0">
        <div>
            <!-- Logo Brand -->
            <div class="flex items-center gap-3 mb-6">
                <div class="w-9 h-9 rounded-xl bg-[#133B2C] text-white font-bold flex items-center justify-center">P</div>
                <div>
                    <div class="font-extrabold text-sm tracking-tight text-slate-900 leading-none">PEMON</div>
                    <div class="text-[10px] tracking-widest text-slate-400 mt-1">BARBERSHOP</div>
                </div>
            </div>

            <!-- Profil Admin Card -->
            <div class="bg-slate-50 border border-slate-200/60 rounded-xl p-3 flex items-center gap-3 mb-6">
                <div class="w-9 h-9 rounded-full bg-[#133B2C] text-white flex items-center justify-center text-xs font-bold">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="overflow-hidden">
                    <div class="text-xs font-bold text-slate-900 truncate">{{ auth()->user()->name ?? 'Admin Barbershop' }}</div>
                    <div class="text-[11px] text-slate-400 capitalize">{{ auth()->user()->role ?? 'Administrator' }}</div>
                </div>
            </div>

            <!-- Navigasi Menu -->
            <nav class="space-y-1.5 text-sm font-medium">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#133B2C] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100 transition">
                    <span>Reservations</span>
                </a>
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('profile.*') ? 'bg-[#133B2C] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span>Profil</span>
                </a>
                <a href="{{ route('admin.services') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.services') ? 'bg-[#133B2C] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span>Services</span>
                </a>
            </nav>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-red-600 hover:bg-red-50 transition">
                <span>&larr; Log Out</span>
<<<<<<< HEAD
            </button>
=======
            </button>

        </form>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 p-8 min-h-screen">
        @yield('content')
    </main>

</div>
</body>
</html>
>>>>>>> a96a0ed (Implement admin services CRUD)
