<?php

namespace Database\Seeders;

use App\Models\Pengaduan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PengaduanSeeder extends Seeder
{
    public function run()
    {
        $faker = \Faker\Factory::create('id_ID'); // Gunakan format Indonesia

        $units = ['Infrastruktur', 'Keamanan', 'Kebersihan', 'Kesehatan', 'Pelayanan Publik'];
        $statuses = ['menunggu', 'proses', 'selesai'];

        for ($i = 1; $i <= 20; $i++) {
            Pengaduan::create([
                'nama' => $faker->name,
                'unit_lapor' => $faker->randomElement($units),
                'detail_laporan' => $faker->sentence(15),
                'status' => $faker->randomElement($statuses),
                'foto' => null, // Untuk seeder biasanya dikosongkan atau diisi path dummy
                'created_at' => $faker->dateTimeBetween('-1 month', 'now'),
            ]);
        }
    }
}