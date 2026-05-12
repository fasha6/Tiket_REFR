<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\CancelRequest;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\RescheduleRequest;
use App\Models\Schedule;
use App\Models\Seat;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function selectSeats(Schedule $schedule)
    {
        $schedule->load('film', 'studio.seats');
        $bookedSeatIds = BookingDetail::whereHas('booking', fn($q) => $q->where('id_jadwal', $schedule->id)->where('status_booking', '!=', 'Cancel'))->pluck('id_kursi')->toArray();
        $methods = PaymentMethod::where('status_metode', 'Aktif')->get();
        return view('booking.seats', compact('schedule', 'bookedSeatIds', 'methods'));
    }

    public function store(Request $request, Schedule $schedule)
    {
        $data = $request->validate([
            'seats' => 'required|array|min:1',
            'seats.*' => 'integer|exists:seats,id',
            'id_metode' => 'required|exists:payment_methods,id',
        ]);

        $selectedSeatIds = collect($data['seats'])->unique()->values();
        $validSeatIds = Seat::whereIn('id', $selectedSeatIds)
            ->where('id_studio', $schedule->id_studio)
            ->where('status_kursi', 'Aktif')
            ->pluck('id');

        $bookedSeatIds = BookingDetail::whereHas('booking', fn($q) => $q->where('id_jadwal', $schedule->id)->where('status_booking', '!=', 'Cancel'))
            ->whereIn('id_kursi', $selectedSeatIds)
            ->pluck('id_kursi');

        if ($validSeatIds->count() !== $selectedSeatIds->count() || $bookedSeatIds->isNotEmpty()) {
            return back()->withInput()->with('error', 'Pilihan kursi tidak valid atau sudah terisi. Silakan pilih ulang.');
        }

        $total = $selectedSeatIds->count() * $schedule->harga_tiket;
        $booking = Booking::create(['kode_booking' => 'LS-'.now()->format('ymd').'-'.Str::upper(Str::random(5)), 'id_user' => Auth::id(), 'id_jadwal' => $schedule->id, 'total_bayar' => $total]);
        foreach ($selectedSeatIds as $seatId) BookingDetail::create(['id_booking' => $booking->id, 'id_kursi' => $seatId, 'harga' => $schedule->harga_tiket]);
        Payment::create(['id_booking' => $booking->id, 'id_metode' => $data['id_metode'], 'bukti_pembayaran' => '-', 'status_pembayaran' => 'Menunggu Pembayaran']);
        return redirect()->route('booking.upload', $booking)->with('success', 'Booking berhasil. Silakan upload bukti pembayaran.');
    }

    public function myBookings()
    {
        $bookings = Booking::with('schedule.film', 'details.seat', 'payment', 'ticket')->where('id_user', Auth::id())->latest()->get();
        return view('booking.mine', compact('bookings'));
    }

    public function uploadForm(Booking $booking)
    {
        $booking->load('schedule.film', 'details.seat', 'payment.method');
        return view('booking.upload', compact('booking'));
    }

    public function uploadProof(Request $request, Booking $booking)
    {
        $request->validate(['bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048', 'catatan_pembeli' => 'nullable|string']);
        $path = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');
        $booking->payment()->update(['bukti_pembayaran' => $path, 'catatan_pembeli' => $request->catatan_pembeli, 'tanggal_upload' => now(), 'status_pembayaran' => 'Menunggu Verifikasi']);
        $booking->update(['status_pembayaran' => 'Menunggu Verifikasi']);
        return redirect()->route('booking.mine')->with('success', 'Bukti pembayaran berhasil dikirim.');
    }

    public function printTicket(Ticket $ticket)
    {
        $ticket->load('booking.user', 'booking.schedule.film', 'booking.schedule.studio', 'booking.details.seat');
        return view('booking.ticket', compact('ticket'));
    }

    public function requestCancel(Request $request, Booking $booking)
    {
        CancelRequest::create(['id_booking' => $booking->id, 'alasan' => $request->alasan ?? 'Pembeli mengajukan cancel']);
        return back()->with('success', 'Pengajuan cancel berhasil dikirim.');
    }

    public function requestReschedule(Request $request, Booking $booking)
    {
        RescheduleRequest::create(['id_booking' => $booking->id, 'id_jadwal_baru' => $booking->id_jadwal, 'alasan' => $request->alasan ?? 'Pembeli mengajukan reschedule']);
        return back()->with('success', 'Pengajuan reschedule berhasil dikirim.');
    }
}
