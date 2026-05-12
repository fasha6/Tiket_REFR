<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Schedule;

class PublicController extends Controller
{
    public function home()
    {
        $films = Film::where('status_film', 'Tayang')->latest()->take(4)->get();
        return view('public.home', compact('films'));
    }

    public function films()
    {
        $films = Film::where('status_film', 'Tayang')->with('schedules.studio')->get();
        return view('public.films', compact('films'));
    }

    public function filmDetail(Film $film)
    {
        $film->load('schedules.studio');
        $schedules = Schedule::with('studio')->where('id_film', $film->id)->where('status_jadwal', 'Aktif')->get();
        return view('public.detail', compact('film', 'schedules'));
    }
}
