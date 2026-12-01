<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Admin UKS',
            'email' => 'admin@uks.test',
            'password' => Hash::make('password'),
        ]);


        // ueser
        Siswa::create([
            'nama'          => 'Ahmad Rizky',
            'kelas'         => 'XI PPLG 1',
            'jurusan'       => 'PPLG',
            'jenis_kelamin' => 'L',
            'no_hp'         => '081234567890'
        ]);

        Siswa::create([
            'nama'          => 'Siti Rahmawati',
            'kelas'         => 'XI PPLG 2',
            'jurusan'       => 'PPLG',
            'jenis_kelamin' => 'P',
            'no_hp'         => '081234567890'
        ]);

        Siswa::create([
            'nama'          => 'Budi Santoso',
            'kelas'         => 'X PPLG 1',
            'jurusan'       => 'PPLG',
            'jenis_kelamin' => 'L',
            'no_hp'         => '081239876540'
        ]);


        //oubat
        Obat::create([
            'nama_obat'     => 'Paracetamol',
            'kategori'      => 'Obat Demam',
            'jumlah_stok'   => 30,
            'satuan'        => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-01',
        ]);

        Obat::create([
            'nama_obat'     => 'Antasida',
            'kategori'      => 'Obat Maag',
            'jumlah_stok'   => 30,
            'satuan'        => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-01',
        ]);

        Obat::create([
            'nama_obat'     => 'Plester Luka',
            'kategori'      => 'Perlengkapan P3K',
            'jumlah_stok'   => 100,
            'satuan'        => 'pcs',
            'tanggal_kadaluarsa' => '2027-12-01',
        ]);
        
    }
}
