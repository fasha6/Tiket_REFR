@extends('layouts.public')
@section('title','Detail Film - LeeSinema')
@section('content')
<div class="mb-3">
    <a href="{{ route('films.index') }}" class="btn btn-outline-dark">&larr; Kembali ke Daftar Film</a>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="poster" style="height:430px">
            <h2>Poster Film</h2>
            <p>{{ $film->judul }}</p>
        </div>
    </div>
    <div class="col-md-8">
        <h1 class="fw-bold">{{ $film->judul }}</h1>
        <p>
            <span class="badge bg-dark">{{ $film->genre }}</span>
            <span class="badge bg-warning text-dark">{{ $film->rating_usia }}</span>
            <span class="badge bg-secondary">{{ $film->durasi_menit }} menit</span>
        </p>

        <h5>Sinopsis</h5>
        <p>{{ $film->sinopsis }}</p>

        <h5>Jadwal Tayang</h5>
        <div class="row g-3">
            @forelse($schedules as $schedule)
                <div class="col-md-6">
                    <div class="card p-3">
                        <b>{{ $schedule->studio->nama_studio }}</b>
                        <p class="mb-1">{{ $schedule->tanggal_tayang }} - {{ substr($schedule->jam_mulai,0,5) }}</p>
                        <p class="mb-2">Rp{{ number_format($schedule->harga_tiket,0,',','.') }}</p>
                        <a href="{{ route('booking.seats',$schedule) }}" class="btn btn-maroon">Booking Tiket</a>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-warning">Belum ada jadwal aktif untuk film ini.</div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
