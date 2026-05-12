<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Film;
use App\Models\Schedule;
use App\Models\Studio;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = ['films' => Film::count(), 'bookings' => Booking::count(), 'tickets' => Booking::where('status_pembayaran','Lunas')->count(), 'income' => Booking::where('status_pembayaran','Lunas')->sum('total_bayar')];
        $bookings = Booking::with('user','schedule.film')->latest()->take(8)->get();
        return view('admin.dashboard', compact('stats','bookings'));
    }

    public function films(){ $films = Film::latest()->get(); return view('admin.films', compact('films')); }
    public function storeFilm(Request $request)
    {
        Film::create($request->validate(['judul'=>'required','genre'=>'required','durasi_menit'=>'required|integer','rating_usia'=>'required','sinopsis'=>'nullable','status_film'=>'required']));
        return back()->with('success','Film berhasil ditambahkan.');
    }

    public function schedules()
    {
        $schedules = Schedule::with('film','studio')->latest()->get(); $films = Film::all(); $studios = Studio::all();
        return view('admin.schedules', compact('schedules','films','studios'));
    }
    public function storeSchedule(Request $request)
    {
        Schedule::create($request->validate(['id_film'=>'required','id_studio'=>'required','tanggal_tayang'=>'required|date','jam_mulai'=>'required','jam_selesai'=>'required','harga_tiket'=>'required|numeric','status_jadwal'=>'required']));
        return back()->with('success','Jadwal berhasil ditambahkan.');
    }
}
