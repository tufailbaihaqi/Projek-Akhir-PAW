@extends('layouts.admin')
@section('title', 'Services')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">
        Manajemen Layanan
    </h1>
    <p class="text-sm text-slate-500 mt-0.5">
        Tambah, ubah, dan hapus layanan barbershop yang tersedia untuk pelanggan.
    </p>
</div>

{{-- Pesan berhasil atau gagal --}}
@if (session('success'))
    <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-700">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
        {{ session('error') }}
    </div>
@endif

{{-- Pesan validasi --}}
@if ($errors->any())
    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- FORM TAMBAH LAYANAN --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm h-fit">

        <h2 class="text-base font-bold text-slate-900 mb-4">
            Tambah Layanan Baru
        </h2>

        <form action="{{ route('admin.services.store') }}"
              method="POST"
              class="space-y-4">

            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">
                    NAMA LAYANAN *
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Contoh: Haircut"
                       required
                       maxlength="120"
                       class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-sm focus:bg-white focus:border-[#133B2C] focus:outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">
                        HARGA (RP) *
                    </label>

                    <input type="number"
                           name="price"
                           value="{{ old('price') }}"
                           placeholder="55000"
                           min="0"
                           required
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-sm focus:bg-white focus:border-[#133B2C] focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">
                        DURASI (MENIT) *
                    </label>

                    <input type="number"
                           name="duration_minutes"
                           value="{{ old('duration_minutes', 45) }}"
                           min="10"
                           required
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-sm focus:bg-white focus:border-[#133B2C] focus:outline-none">
                </div>

            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">
                    DESKRIPSI
                </label>

                <textarea name="description"
                          rows="3"
                          placeholder="Deskripsi singkat layanan..."
                          class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-sm focus:bg-white focus:border-[#133B2C] focus:outline-none">{{ old('description') }}</textarea>
            </div>

            <button type="submit"
                    class="w-full bg-[#133B2C] hover:bg-[#0D2B20] text-white font-semibold text-sm py-2.5 rounded-xl transition">
                + Simpan Layanan
            </button>

        </form>
    </div>


    {{-- TABEL DAFTAR LAYANAN --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">

        <div class="p-4 border-b border-slate-100">
            <span class="text-xs font-semibold text-slate-500">
                Total: {{ $services->count() }} layanan
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left border-collapse">

                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400 bg-slate-50/60">
                        <th class="py-3.5 px-5">LAYANAN</th>
                        <th class="py-3.5 px-5">HARGA</th>
                        <th class="py-3.5 px-5">STATUS</th>
                        <th class="py-3.5 px-5 text-right">AKSI</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-sm">

                    @forelse ($services as $service)

                        <tr class="hover:bg-slate-50/70">

                            <td class="py-4 px-5">
                                <div class="font-bold text-slate-900">
                                    {{ $service->name }}
                                </div>

                                <div class="text-xs text-slate-500 mt-1">
                                    {{ $service->description ?? '-' }}
                                </div>
                            </td>

                            <td class="py-4 px-5 font-semibold text-slate-800 whitespace-nowrap">
                                Rp {{ number_format($service->price, 0, ',', '.') }}

                                <span class="block text-xs text-slate-400 font-normal">
                                    {{ $service->duration_minutes }} menit
                                </span>
                            </td>

                            <td class="py-4 px-5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                    {{ $service->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>

                            <td class="py-4 px-5 text-right whitespace-nowrap">

                                {{-- TOMBOL EDIT --}}
                                <details class="inline-block text-left">
                                    <summary class="inline-block cursor-pointer px-3 py-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 text-xs font-semibold">
                                        Edit
                                    </summary>

                                    <div class="mt-3 p-4 bg-slate-50 border border-slate-200 rounded-xl min-w-64">

                                        <h3 class="font-bold text-slate-800 mb-3">
                                            Edit Layanan
                                        </h3>

                                        <form action="{{ route('admin.services.update', $service) }}"
                                              method="POST"
                                              class="space-y-3">

                                            @csrf
                                            @method('PUT')

                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">
                                                    Nama Layanan
                                                </label>

                                                <input type="text"
                                                       name="name"
                                                       value="{{ $service->name }}"
                                                       required
                                                       maxlength="120"
                                                       class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                                            </div>

                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">
                                                    Harga (Rp)
                                                </label>

                                                <input type="number"
                                                       name="price"
                                                       value="{{ $service->price }}"
                                                       min="0"
                                                       required
                                                       class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                                            </div>

                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">
                                                    Durasi (Menit)
                                                </label>

                                                <input type="number"
                                                       name="duration_minutes"
                                                       value="{{ $service->duration_minutes }}"
                                                       min="10"
                                                       required
                                                       class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                                            </div>

                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">
                                                    Deskripsi
                                                </label>

                                                <textarea name="description"
                                                          rows="3"
                                                          class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">{{ $service->description }}</textarea>
                                            </div>

                                            <button type="submit"
                                                    class="w-full bg-[#133B2C] hover:bg-[#0D2B20] text-white py-2 rounded-lg text-xs font-semibold">
                                                Simpan Perubahan
                                            </button>

                                        </form>
                                    </div>
                                </details>


                                {{-- TOMBOL HAPUS --}}
                                <form action="{{ route('admin.services.destroy', $service) }}"
                                      method="POST"
                                      class="inline-block"
                                      onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 text-xs font-semibold">
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4"
                                class="py-12 text-center text-sm text-slate-400">
                                Belum ada layanan yang ditambahkan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection
