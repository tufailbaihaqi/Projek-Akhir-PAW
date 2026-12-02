<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // Menampilkan seluruh layanan
    public function index()
    {
        $services = Service::latest()->get();

        return view('admin.services', compact('services'));
    }

    // Menambahkan layanan baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'duration_minutes' => ['required', 'integer', 'min:10'],
        ]);

        Service::create($data + ['is_active' => true]);

        return back()->with('success', 'Layanan berhasil ditambahkan.');
    }

    // Memperbarui layanan
    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'duration_minutes' => ['required', 'integer', 'min:10'],
        ]);

        $service->update($data);

        return back()->with('success', 'Layanan berhasil diperbarui.');
    }

    // Menghapus layanan
    public function destroy(Service $service)
    {
        if ($service->bookings()->exists()) {
            return back()->with(
                'error',
                'Layanan tidak dapat dihapus karena sudah memiliki reservasi.'
            );
        }

        $service->delete();

        return back()->with('success', 'Layanan berhasil dihapus.');
    }
}
