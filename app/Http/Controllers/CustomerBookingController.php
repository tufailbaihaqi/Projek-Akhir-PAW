<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerBookingController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::where('is_active', true)->orderBy('price')->get();
        $selectedDate = $request->input('date', now()->toDateString());

        $allSlots = ['09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00', '17:00', '19:00', '20:00'];
        $bookedSlots = Booking::whereDate('booking_date', $selectedDate)
            ->where('status', '!=', 'canceled')
            ->pluck('time_slot')
            ->toArray();

        return view('customer.catalog-booking', compact('services', 'allSlots', 'bookedSlots', 'selectedDate'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'time_slot' => ['required', 'string'],
        ]);

        $exists = Booking::whereDate('booking_date', $data['booking_date'])
            ->where('time_slot', $data['time_slot'])
            ->where('status', '!=', 'canceled')
            ->exists();

        if ($exists) {
            return back()->withErrors(['time_slot' => 'Slot waktu tersebut baru saja dipesan. Silakan pilih jam lain.'])->withInput();
        }

        $service = Service::findOrFail($data['service_id']);

        Booking::create([
            'user_id' => Auth::id(),
            'service_id' => $service->id,
            'customer_name' => $data['customer_name'],
            'customer_phone' => $data['customer_phone'],
            'booking_date' => $data['booking_date'],
            'time_slot' => $data['time_slot'],
            'total_price' => $service->price,
            'payment_status' => 'unpaid',
            'status' => 'confirmed',
        ]);

        return back()->with('success', 'Reservasi berhasil dibuat untuk layanan ' . $service->name . ' pada ' . $data['booking_date'] . ' pukul ' . $data['time_slot'] . '.');
    }
}
