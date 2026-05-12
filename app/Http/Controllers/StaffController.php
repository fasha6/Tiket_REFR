<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
    public function dashboard()
    {
        $tickets = Ticket::with('booking.user','booking.schedule.film','booking.schedule.studio','booking.details.seat')->latest()->take(20)->get();
        return view('staff.dashboard', compact('tickets'));
    }
    public function checkin(){ return view('staff.checkin', ['ticket' => null]); }
    public function searchTicket(Request $request)
    {
        $ticket = Ticket::with('booking.user','booking.schedule.film','booking.schedule.studio','booking.details.seat')->where('kode_tiket', $request->kode_tiket)->first();
        return view('staff.checkin', compact('ticket'));
    }
    public function validateCheckin(Ticket $ticket)
    {
        $ticket->update(['status_tiket' => 'Digunakan', 'checkin_at' => now(), 'checkin_by' => Auth::id()]);
        return back()->with('success', 'Tiket valid dan berhasil check-in.');
    }
}
