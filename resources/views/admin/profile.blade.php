@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.customer')

@section('title', 'Profil')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Profil Saya</h1>
    <p class="text-sm text-slate-500 mt-0.5">Perbarui data akun kamu. Email dan peran hanya bisa dilihat.</p>
</div>

<div class="bg-white border border-slate-200/80 rounded-2xl p-6 max-w-2xl">
    <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-xs font-bold text-slate-600 mb-1.5">NAMA LENGKAP</label>
            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-[#133B2C]/20">
            @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1.5">EMAIL</label>
            <input type="text" value="{{ $user->email }}" disabled
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-100 text-sm text-slate-500">
        </div>

        <div>
            <label for="phone" class="block text-xs font-bold text-slate-600 mb-1.5">NOMOR WHATSAPP</label>
            <div class="flex">
                <span class="inline-flex items-center px-4 rounded-l-xl border border-r-0 border-slate-200 bg-slate-100 text-sm text-slate-600">+62</span>
                <input id="phone" type="text" name="phone" value="{{ old('phone', $localPhone) }}"
                       class="flex-1 px-4 py-2.5 rounded-r-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-[#133B2C]/20">
            </div>
            @error('phone') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="branch" class="block text-xs font-bold text-slate-600 mb-1.5">CABANG STUDIO</label>
            <input id="branch" type="text" name="branch" value="{{ old('branch', $user->branch) }}"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-[#133B2C]/20">
            @error('branch') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1.5">PERAN</label>
            <input type="text" value="{{ ucfirst($user->role ?? '') }}" disabled
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-100 text-sm text-slate-500">
        </div>

        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#133B2C] text-white text-sm font-semibold hover:bg-[#0f2c21] transition">
            Simpan Perubahan
        </button>
    </form>
</div>
@endsection