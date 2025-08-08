<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Berita;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data berita untuk tahun ini
        $currentYear = Carbon::now()->year;
        $currentMonth = Carbon::now()->month;

        // Berita untuk bulan-bulan sebelumnya
        for ($month = 1; $month <= $currentMonth; $month++) {
            $count = rand(3, 8); // Random jumlah berita per bulan
            for ($i = 0; $i < $count; $i++) {
                $date = Carbon::create($currentYear, $month, rand(1, 28));
                $judul = "Berita Test " . $date->format('F Y') . " #" . ($i + 1);
                
                $slug = Str::slug($judul);
                if (!\App\Models\Berita::where('slug', $slug)->exists()) {
                    Berita::create([
                        'judul' => $judul,
                        'slug' => $slug,
                        'deskripsi' => "Ini adalah deskripsi test untuk $judul",
                        'gambar' => 'default.jpg',
                        'created_at' => $date,
                        'updated_at' => $date,
                    ]);
                }
            }
        }

        // Berita untuk tahun-tahun sebelumnya
        for ($year = $currentYear - 2; $year < $currentYear; $year++) {
            for ($month = 1; $month <= 12; $month++) {
                $count = rand(2, 5); // Random jumlah berita per bulan
                for ($i = 0; $i < $count; $i++) {
                    $date = Carbon::create($year, $month, rand(1, 28));
                    $judul = "Berita Test " . $date->format('F Y') . " #" . ($i + 1);
                    
                    $slug = Str::slug($judul);
                    if (!\App\Models\Berita::where('slug', $slug)->exists()) {
                        Berita::create([
                            'judul' => $judul,
                            'slug' => $slug,
                            'deskripsi' => "Ini adalah deskripsi test untuk $judul",
                            'gambar' => 'default.jpg',
                            'created_at' => $date,
                            'updated_at' => $date,
                        ]);
                    }
                }
            }
        }

        // Berita untuk 7 hari terakhir
        for ($day = 6; $day >= 0; $day--) {
            $date = Carbon::now()->subDays($day);
            $count = rand(1, 3); // Random jumlah berita per hari
            for ($i = 0; $i < $count; $i++) {
                $judul = "Berita Test " . $date->format('d F Y') . " #" . ($i + 1);
                
                $slug = Str::slug($judul);
                if (!\App\Models\Berita::where('slug', $slug)->exists()) {
                    Berita::create([
                        'judul' => $judul,
                        'slug' => $slug,
                        'deskripsi' => "Ini adalah deskripsi test untuk $judul",
                        'gambar' => 'default.jpg',
                        'created_at' => $date,
                        'updated_at' => $date,
                    ]);
                }
            }
        }
    }
} 