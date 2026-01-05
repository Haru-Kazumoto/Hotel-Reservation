<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateBookingRequest;
use App\Models\Booking;
use App\Models\Kamar;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        return view('booking.index', [
            'data_booking' => Booking::with('kamar', 'user')->latest()->get()
        ]);
    }

    public function create(int $id)
    {
        return view('booking.create', [
            'kamar' => Kamar::find($id)
        ]);
    }

    public function store(CreateBookingRequest $request, int $id)
    {
        // dd('MASUK STORE', $id, $request->all());
        $data = $request->validated();

        $kamar = Kamar::find($id);

        $checkin  = Carbon::parse($data['tanggal_checkin']);
        $checkout = Carbon::parse($data['tanggal_checkout']);

        $jumlahHari = $checkin->diffInDays($checkout);
        $jumlahHari = max($jumlahHari, 1); // minimal 1 hari

        $totalHarga = $jumlahHari * $kamar->harga;

        Booking::create([
            'tanggal_checkin' => $data['tanggal_checkin'],
            'tanggal_checkout' => $data['tanggal_checkout'],
            'status' => 'WAITING',
            'total_harga_booking' => $totalHarga,
            'metode_pembayaran' => $data['metode_pembayaran'],
            'user_id' => Auth::id(),
            'kamar_id' => $id
        ]);

        return redirect()->route('dashboard');
    }

    public function history()
    {
        $history_checkin = Booking::with('kamar')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('booking.history', [
            'history_checkin' => $history_checkin
        ]);
    }

    public function approve(int $id)
    {
        $booking = Booking::find($id);

        $booking->update(['status' => 'APPROVED']);

        Kamar::where("id", $booking->kamar_id)->update(['tersedia' => false]);

        return back()->with("success", "Berhasil diperbarui");
    }

    public function reject(int $id)
    {
        $booking = Booking::find($id);

        $booking->update(['status' => 'REJECTED']);

        return back()->with("success", "Berhasil diperbarui");
    }

    public function checkedOut(int $id)
    {
        $booking = Booking::find($id);

        $booking->update(['status' => 'CHECKED_OUT']);
        
        Kamar::where("id", $booking->kamar_id)->update(['tersedia' => true]);

        return back()->with("success", "Berhasil diperbarui");
    }
}
