<?php

namespace Database\Seeders;

use App\Models\Kendaraan;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (['admin', 'pemohon_1', 'pemohon_2'] as $name) {
            $users[$name] = User::firstOrCreate(['email' => $name.'@example.com'], [
                'name' => $name,
                'role' => $name === 'admin' ? 'admin' : 'pemohon',
                'password' => 'password',
            ]);
        }

        foreach ([1 => 'Minibus Kampus', 2 => 'Mobil Bak'] as $i => $nama) {
            $kendaraan = Kendaraan::firstOrCreate(['kode' => 'KD0'.$i], ['nama' => $nama]);
            Permintaan::firstOrCreate(['kode' => 'PJ0'.$i], [
                'user_id' => $users['pemohon_'.$i]->id,
                'kendaraan_id' => $kendaraan->id,
                'catatan' => $i === 1 ? 'Antar peserta seminar' : 'Angkut meja kegiatan kampus',
            ]);
        }
    }
}
