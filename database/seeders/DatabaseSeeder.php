<?php

namespace Database\Seeders;

use App\Models\Film;
use App\Models\PaymentMethod;
use App\Models\Role;
use App\Models\Schedule;
use App\Models\Seat;
use App\Models\Studio;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [];
        foreach (['Admin','Pembeli','Keuangan','Petugas'] as $role) $roles[$role] = Role::create(['nama_role' => $role, 'deskripsi' => 'Role '.$role.' LeeSinema']);
        User::create(['id_role'=>$roles['Admin']->id,'nama_lengkap'=>'Admin LeeSinema','email'=>'admin@leesinema.test','no_hp'=>'0811111111','password'=>Hash::make('password123')]);
        User::create(['id_role'=>$roles['Pembeli']->id,'nama_lengkap'=>'Pembeli Demo','email'=>'pembeli@leesinema.test','no_hp'=>'0822222222','password'=>Hash::make('password123')]);
        User::create(['id_role'=>$roles['Keuangan']->id,'nama_lengkap'=>'Keuangan Demo','email'=>'keuangan@leesinema.test','no_hp'=>'0833333333','password'=>Hash::make('password123')]);
        User::create(['id_role'=>$roles['Petugas']->id,'nama_lengkap'=>'Petugas Demo','email'=>'petugas@leesinema.test','no_hp'=>'0844444444','password'=>Hash::make('password123')]);

        $films = collect([
            ['judul'=>'Langit Merah Surabaya','genre'=>'Drama, Keluarga','durasi_menit'=>108,'rating_usia'=>'13+','sinopsis'=>'Kisah keluarga muda menjaga harapan di tengah kota besar.'],
            ['judul'=>'Operasi Senyap','genre'=>'Action, Thriller','durasi_menit'=>125,'rating_usia'=>'17+','sinopsis'=>'Agen rahasia menjalankan misi terakhir sebelum identitasnya terbongkar.'],
            ['judul'=>'Komedi Kampus','genre'=>'Komedi','durasi_menit'=>95,'rating_usia'=>'SU','sinopsis'=>'Mahasiswa mengejar lomba teknologi dengan berbagai kejadian lucu.'],
        ])->map(fn($film) => Film::create($film));

        $studio1 = Studio::create(['nama_studio'=>'Studio 1','kapasitas'=>48]);
        $studio2 = Studio::create(['nama_studio'=>'Studio 2','kapasitas'=>48]);
        foreach ([$studio1, $studio2] as $studio) foreach (range('A','F') as $row) foreach (range(1,8) as $number) Seat::create(['id_studio'=>$studio->id,'kode_kursi'=>$row.$number,'baris'=>$row,'nomor'=>$number]);

        Schedule::create(['id_film'=>$films[0]->id,'id_studio'=>$studio1->id,'tanggal_tayang'=>now()->addDay()->toDateString(),'jam_mulai'=>'13:00','jam_selesai'=>'14:48','harga_tiket'=>45000]);
        Schedule::create(['id_film'=>$films[1]->id,'id_studio'=>$studio2->id,'tanggal_tayang'=>now()->addDay()->toDateString(),'jam_mulai'=>'16:00','jam_selesai'=>'18:05','harga_tiket'=>50000]);
        Schedule::create(['id_film'=>$films[2]->id,'id_studio'=>$studio1->id,'tanggal_tayang'=>now()->addDays(2)->toDateString(),'jam_mulai'=>'19:00','jam_selesai'=>'20:35','harga_tiket'=>40000]);

        foreach ([['BCA','1234567890'], ['Mandiri','9876543210'], ['BRI','1122334455'], ['Dana','081234567890'], ['Gopay','081234567891']] as $method) PaymentMethod::create(['nama_metode'=>$method[0], 'nomor_tujuan'=>$method[1], 'atas_nama'=>'LeeSinema Indonesia']);
    }
}
