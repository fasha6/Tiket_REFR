<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class FinanceController extends Controller
{
    public function approval()
    {
        $payments = Payment::with('booking.user','booking.schedule.film','method')->latest()->get();
        return view('finance.approval', compact('payments'));
    }

    public function detail(Payment $payment)
    {
        $payment->load('booking.user','booking.schedule.film','booking.schedule.studio','booking.details.seat','method');
        return view('finance.detail', compact('payment'));
    }

    public function approve(Payment $payment)
    {
        $payment->update(['status_pembayaran' => 'Disetujui', 'verified_by' => Auth::id(), 'catatan_verifikasi' => request('catatan_verifikasi')]);
        $payment->booking->update(['status_pembayaran' => 'Lunas']);
        Ticket::firstOrCreate(['id_booking' => $payment->id_booking], ['kode_tiket' => 'TKT-'.Str::upper(Str::random(10)), 'qr_code' => 'QR-'.$payment->booking->kode_booking, 'status_tiket' => 'Aktif']);
        return redirect()->route('finance.approval')->with('success', 'Pembayaran disetujui dan tiket dibuat.');
    }

    public function reject(Payment $payment)
    {
        $payment->update(['status_pembayaran' => 'Ditolak', 'verified_by' => Auth::id(), 'catatan_verifikasi' => request('catatan_verifikasi')]);
        $payment->booking->update(['status_pembayaran' => 'Ditolak']);
        return redirect()->route('finance.approval')->with('error', 'Pembayaran ditolak. Pembeli dapat upload ulang.');
    }
}
