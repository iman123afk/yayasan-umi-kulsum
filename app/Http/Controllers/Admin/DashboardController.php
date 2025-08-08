<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // Fungsi untuk menampilkan halaman dashboard
    public function index()
    {
        try {
            // Hitung total berita
            $totalBerita = Berita::count();

            // Hitung total galeri
            $totalGaleri = Galeri::count();

            // Ambil aktivitas terbaru dari log lokal
            $activities = ActivityLog::with('user')->latest()->take(5)->get();

            // Ambil data statistik berita (contoh: statistik harian)
            $statistikHarian = Berita::selectRaw('DATE(created_at) as tanggal, COUNT(*) as total')
                ->groupBy('tanggal')
                ->orderBy('tanggal', 'desc')
                ->limit(7)
                ->get()
                ->pluck('total', 'tanggal')
                ->toArray();

            // Ambil data statistik bulanan
            $statistikBulanan = Berita::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as bulan, COUNT(*) as total')
                ->groupBy('bulan')
                ->orderBy('bulan', 'desc')
                ->limit(12)
                ->get()
                ->pluck('total', 'bulan')
                ->toArray();

            // Ambil data statistik tahunan
            $statistikTahunan = Berita::selectRaw('YEAR(created_at) as tahun, COUNT(*) as total')
                ->groupBy('tahun')
                ->orderBy('tahun', 'desc')
                ->limit(5)
                ->get()
                ->pluck('total', 'tahun')
                ->toArray();

            // Pastikan array tidak kosong
            if (empty($statistikHarian)) {
                $statistikHarian = [Carbon::now()->format('d M') => 0];
            }
            if (empty($statistikBulanan)) {
                $statistikBulanan = [Carbon::now()->format('M') => 0];
            }
            if (empty($statistikTahunan)) {
                $statistikTahunan = [Carbon::now()->year => 0];
            }

            return view('admin.dashboard.index', [
                'totalBerita' => $totalBerita ?? 0,
                'totalGaleri' => $totalGaleri ?? 0,
                'activities' => $activities,
                'statistikBulanan' => $statistikBulanan,
                'statistikHarian' => $statistikHarian,
                'statistikTahunan' => $statistikTahunan
            ]);
        } catch (\Exception $e) {
            // Jika terjadi error, kirim nilai default
            return view('admin.dashboard.index', [
                'totalBerita' => 0,
                'totalGaleri' => 0,
                'activities' => collect(),
                'statistikBulanan' => [Carbon::now()->format('M') => 0],
                'statistikHarian' => [Carbon::now()->format('d M') => 0],
                'statistikTahunan' => [Carbon::now()->year => 0]
            ]);
        }
    }
}
