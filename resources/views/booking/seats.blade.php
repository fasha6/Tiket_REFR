@extends('layouts.public')
@section('title','Pilih Kursi - LeeSinema')
@section('content')
<div class="mb-3">
    <a href="{{ route('films.show',$schedule->film) }}" class="btn btn-outline-dark">&larr; Kembali ke Detail Film</a>
</div>

<h1 class="fw-bold">Pilih Kursi</h1>
<div class="card p-4 rounded-4 border-0 shadow-sm">
    <h4>{{ $schedule->film->judul }}</h4>
    <p class="mb-1">{{ $schedule->studio->nama_studio }} - {{ $schedule->tanggal_tayang }} {{ substr($schedule->jam_mulai,0,5) }}</p>
    <p class="fw-bold">Harga per tiket: Rp{{ number_format($schedule->harga_tiket,0,',','.') }}</p>

    <form method="POST" action="{{ route('booking.store',$schedule) }}" id="seat-form">
        @csrf
        <div class="text-center bg-dark text-white rounded-pill py-2 mb-4">LAYAR BIOSKOP</div>

        <div class="text-center mb-3">
            @foreach($schedule->studio->seats->groupBy('baris') as $row => $seats)
                <div class="seat-row">
                    @foreach($seats as $seat)
                        @php($isBooked = in_array($seat->id, $bookedSeatIds))
                        <label class="seat-label">
                            <input
                                type="checkbox"
                                name="seats[]"
                                value="{{ $seat->id }}"
                                data-code="{{ $seat->kode_kursi }}"
                                class="seat-input"
                                @if($isBooked) disabled @endif
                            >
                            <span class="seat @if($isBooked) seat-used @else seat-ready @endif d-inline-flex align-items-center justify-content-center">
                                {{ $seat->kode_kursi }}
                            </span>
                        </label>
                    @endforeach
                </div>
            @endforeach
        </div>

        <div class="d-flex flex-wrap gap-3 mb-4">
            <span><span class="seat seat-ready d-inline-flex align-items-center justify-content-center">A1</span> Tersedia</span>
            <span><span class="seat seat-selected d-inline-flex align-items-center justify-content-center">A1</span> Dipilih</span>
            <span><span class="seat seat-used d-inline-flex align-items-center justify-content-center">A1</span> Terisi</span>
        </div>

        <div class="alert alert-warning">
            <div><b>Kursi dipilih:</b> <span id="selected-seats">Belum ada</span></div>
            <div><b>Jumlah tiket:</b> <span id="selected-count">0</span></div>
            <div><b>Total bayar:</b> <span id="selected-total">Rp0</span></div>
        </div>

        <label class="form-label fw-bold">Metode Pembayaran Manual</label>
        <select name="id_metode" class="form-select mb-3" required>
            @foreach($methods as $method)
                <option value="{{ $method->id }}">{{ $method->nama_metode }} - {{ $method->nomor_tujuan }}</option>
            @endforeach
        </select>

        <button class="btn btn-maroon" id="booking-button" disabled>Booking Sekarang</button>
    </form>
</div>

<script>
    const seatInputs = document.querySelectorAll('.seat-input');
    const selectedSeats = document.getElementById('selected-seats');
    const selectedCount = document.getElementById('selected-count');
    const selectedTotal = document.getElementById('selected-total');
    const bookingButton = document.getElementById('booking-button');
    const ticketPrice = Number(@json((int) $schedule->harga_tiket));
    const rupiah = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });

    function updateSeatSummary() {
        const selected = Array.from(seatInputs)
            .filter(input => input.checked)
            .map(input => input.dataset.code);

        selectedSeats.textContent = selected.length ? selected.join(', ') : 'Belum ada';
        selectedCount.textContent = selected.length;
        selectedTotal.textContent = rupiah.format(selected.length * ticketPrice);
        bookingButton.disabled = selected.length === 0;
    }

    seatInputs.forEach(input => input.addEventListener('change', updateSeatSummary));
    updateSeatSummary();
</script>
@endsection
