<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Kamar;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin()
    {
        $total_kamar = [
            'tersedia' => Kamar::where('tersedia', true)->count(),
            'total' => Kamar::count()
        ];

        $total_customer = User::where('is_admin', false)->count();

        $total_booking = [
            'aktif' => Booking::where('status', 'APPROVED')->count(),
            'total' => Booking::count()
        ];

        $booking_terbaru = Booking::with('kamar','user')->whereBetween('created_at', [
            now()->startOfDay(),
            now()->endOfDay()
        ])
            ->latest()
            ->get();

        return view('dashboard-admin', [
            'total_kamar' => $total_kamar,
            'total_customer' => $total_customer,
            'total_booking' => $total_booking,
            'booking_terbaru' => $booking_terbaru
        ]);
    }

    public function user()
    {

        return view('dashboard', [
            'data_kamar' => Kamar::latest()->get()
        ]);
    }
}
