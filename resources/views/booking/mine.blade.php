@extends('layouts.public')
@section('title','Booking Saya - LeeSinema')
@section('content')
<h1 class="fw-bold mb-3">Booking Saya</h1>

@if($bookings->isEmpty())
    <div class="alert alert-warning">Belum ada booking tiket.</div>
@else
    <div class="booking-mobile-list">
        @foreach($bookings as $booking)
            <div class="booking-card">
                <div class="d-flex justify-content-between gap-3 mb-2">
                    <div>
                        <div class="booking-label">Kode</div>
                        <div class="fw-bold">{{ $booking->kode_booking }}</div>
                    </div>
                    <span class="badge bg-info align-self-start">{{ $booking->status_booking }}</span>
                </div>

                <h5 class="fw-bold mb-1">{{ $booking->schedule->film->judul }}</h5>
                <div class="booking-meta">{{ $booking->schedule->tanggal_tayang }} {{ substr($booking->schedule->jam_mulai,0,5) }}</div>

                <div class="booking-info-grid mt-3">
                    <div>
                        <div class="booking-label">Kursi</div>
                        <div>{{ $booking->details->pluck('seat.kode_kursi')->join(', ') }}</div>
                    </div>
                    <div>
                        <div class="booking-label">Total</div>
                        <div class="fw-bold">Rp{{ number_format($booking->total_bayar,0,',','.') }}</div>
                    </div>
                </div>

                <div class="mt-3">
                    <div class="booking-label">Status Pembayaran</div>
                    <span class="badge bg-warning text-dark">{{ $booking->status_pembayaran }}</span>
                </div>

                <div class="booking-actions mt-3">
                    <a class="btn btn-sm btn-maroon" href="{{ route('booking.upload',$booking) }}">Upload Bukti</a>
                    @if($booking->ticket)
                        <a class="btn btn-sm btn-gold" href="{{ route('ticket.print',$booking->ticket) }}">Cetak Tiket</a>
                    @endif
                    <form method="POST" action="{{ route('booking.cancel',$booking) }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger">Cancel</button>
                    </form>
                    <form method="POST" action="{{ route('booking.reschedule',$booking) }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-secondary">Reschedule</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="booking-table-wrap">
        <table class="table table-bordered bg-white align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Kode</th>
                    <th>Film</th>
                    <th>Jadwal</th>
                    <th>Kursi</th>
                    <th>Total</th>
                    <th>Status Booking</th>
                    <th>Status Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                    <tr>
                        <td>{{ $booking->kode_booking }}</td>
                        <td>{{ $booking->schedule->film->judul }}</td>
                        <td>{{ $booking->schedule->tanggal_tayang }} {{ substr($booking->schedule->jam_mulai,0,5) }}</td>
                        <td>{{ $booking->details->pluck('seat.kode_kursi')->join(', ') }}</td>
                        <td>Rp{{ number_format($booking->total_bayar,0,',','.') }}</td>
                        <td><span class="badge bg-info">{{ $booking->status_booking }}</span></td>
                        <td><span class="badge bg-warning text-dark">{{ $booking->status_pembayaran }}</span></td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a class="btn btn-sm btn-maroon" href="{{ route('booking.upload',$booking) }}">Upload Bukti</a>
                                @if($booking->ticket)
                                    <a class="btn btn-sm btn-gold" href="{{ route('ticket.print',$booking->ticket) }}">Cetak Tiket</a>
                                @endif
                                <form method="POST" action="{{ route('booking.cancel',$booking) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger">Cancel</button>
                                </form>
                                <form method="POST" action="{{ route('booking.reschedule',$booking) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-secondary">Reschedule</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
