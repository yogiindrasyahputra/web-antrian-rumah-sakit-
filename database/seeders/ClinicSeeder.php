<?php

namespace Database\Seeders;

use App\Models\Clinic;
use Illuminate\Database\Seeder;

class ClinicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clinics = [
            ['name' => 'Poli Umum', 'slug' => 'poli-umum', 'queue_prefix' => 'UMU', 'description' => 'Pemeriksaan kesehatan umum dan konsultasi awal.', 'service_minutes' => 12],
            ['name' => 'Poli Anak', 'slug' => 'poli-anak', 'queue_prefix' => 'ANA', 'description' => 'Layanan kesehatan yang ramah untuk anak dan keluarga.', 'service_minutes' => 15],
            ['name' => 'Poli Gigi', 'slug' => 'poli-gigi', 'queue_prefix' => 'GIG', 'description' => 'Pemeriksaan dan perawatan kesehatan gigi.', 'service_minutes' => 20],
            ['name' => 'Poli Mata', 'slug' => 'poli-mata', 'queue_prefix' => 'MAT', 'description' => 'Pemeriksaan penglihatan dan kesehatan mata.', 'service_minutes' => 18],
            ['name' => 'Poli Jantung', 'slug' => 'poli-jantung', 'queue_prefix' => 'JAN', 'description' => 'Konsultasi layanan kardiovaskular.', 'service_minutes' => 25],
            ['name' => 'Poli Kandungan', 'slug' => 'poli-kandungan', 'queue_prefix' => 'KAN', 'description' => 'Pendampingan kesehatan ibu dan keluarga.', 'service_minutes' => 20],
            ['name' => 'Laboratorium', 'slug' => 'laboratorium', 'queue_prefix' => 'LAB', 'description' => 'Pemeriksaan laboratorium sesuai arahan tenaga medis.', 'service_minutes' => 10],
            ['name' => 'Farmasi', 'slug' => 'farmasi', 'queue_prefix' => 'FAR', 'description' => 'Pengambilan resep dan informasi penggunaan obat.', 'service_minutes' => 8],
        ];

        foreach ($clinics as $clinic) {
            Clinic::firstOrCreate(['slug' => $clinic['slug']], $clinic);
        }
    }
}
