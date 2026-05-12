@extends('layouts.public')
@section('title','Beranda - LeeSinema')
@section('content')
<section class="p-5 rounded-4 text-white" style="background:linear-gradient(135deg,#120b0b,#7b1e1e)">
    <div class="row align-items-center">
        <div class="col-md-7">
            <h1 class="display-4 fw-bold">Selamat Datang di LeeSinema</h1>
            <p class="lead">Booking tiket bioskop online dengan mudah dan cepat.</p>
            <a href="#film-sedang-tayang" class="btn btn-gold btn-lg">Lihat Film Sedang Tayang</a>
        </div>
        <div class="col-md-5">
            <div class="poster">
                <h3>Poster Film</h3>
                <p>LeeSinema</p>
            </div>
        </div>
    </div>
</section>
<h3 id="film-sedang-tayang" class="fw-bold mt-5 mb-3">Film Sedang Tayang</h3>
<div class="row g-4">
    @foreach($films as $film)
        <div class="col-md-3">
            <div class="card card-film p-2">
                <div class="poster">
                    <b>Poster Film</b>
                    <small>{{ $film->judul }}</small>
                </div>
                <div class="card-body">
                    <h5>{{ $film->judul }}</h5>
                    <p class="small text-muted">{{ $film->genre }} - {{ $film->durasi_menit }} menit</p>
                    <a class="btn btn-maroon w-100" href="{{ route('films.show',$film) }}">Detail</a>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
