<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Kontak;
use App\Models\HomepageSetting;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function beranda()
    {
        $settings = HomepageSetting::firstOrCreate([], [
            'title' => 'Selamat Datang Di [DPC Gerindra Kab.Wonosobo]',
            'subtitle' => 'Mempertahankan kedaulatan dan tegaknya Negara Kesatuan Republik Indonesia yang berdasarkan Pancasila dan Undang-Undang Dasar 1945 yang ditetapkan pada tanggal 18 Agustus 1945.',
            'title_highlight_color' => '#B91C1C',
            'button_one_text' => 'Gerindra Pusat',
            'button_one_url' => 'https://gerindra.id/',
            'button_two_text' => 'Kontak Me',
            'button_two_url' => '/kontak',
        ]);
        $berita_terbaru = Berita::latest()->take(4)->get();
        $galeri = Galeri::latest()->take(6)->get();
        return view('pages.beranda', compact('berita_terbaru', 'galeri', 'settings'));
    }

    public function berita()
    {
        $beritas = Berita::latest()->paginate(10);
        return view('pages.berita.index', compact('beritas'));
    }

    public function detailBerita($slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();
        $previousBerita = Berita::where('id', '<', $berita->id)->latest()->first();
        $nextBerita = Berita::where('id', '>', $berita->id)->oldest()->first();
        $relatedBeritas = Berita::where('id', '!=', $berita->id)
                               ->latest()
                               ->take(3)
                               ->get();
        return view('pages.berita.show', compact('berita', 'previousBerita', 'nextBerita', 'relatedBeritas'));
    }

    public function galeri()
    {
        $galeri = Galeri::latest()->paginate(12);
        return view('pages.galeri', compact('galeri'));
    }

    public function kontak()
    {
        $kontak = Kontak::first();
        return view('pages.kontak', compact('kontak'));
    }

    public function profile()
    {
        return view('pages.profile.index');
    }

    public function donasi()
    {
        return view('pages.donasi');
    }

    public function struktur()
    {
        return view('pages.struktur');
    }

    public function program()
    {
        // Data program bisa diubah sesuai kebutuhan
        $programs = [
            [
                'title' => 'Beasiswa Pendidikan',
                'desc' => 'Memberikan bantuan pendidikan kepada anak-anak yatim, dhuafa, dan keluarga kurang mampu di Wonosobo.',
                'icon' => 'fa-solid fa-graduation-cap',
                'color' => 'bg-green-100',
                'image' => 'img/Logoyayasan.png',
            ],
            [
                'title' => 'Santunan Sosial',
                'desc' => 'Santunan rutin untuk anak yatim, lansia, dan keluarga prasejahtera setiap bulan dan hari besar Islam.',
                'icon' => 'fa-solid fa-hands-holding-heart',
                'color' => 'bg-yellow-100',
                'image' => 'img/Logoyayasan.png',
            ],
            [
                'title' => 'Pelatihan Keterampilan',
                'desc' => 'Pelatihan menjahit, komputer, dan keterampilan lain untuk meningkatkan kemandirian ekonomi.',
                'icon' => 'fa-solid fa-chalkboard-teacher',
                'color' => 'bg-blue-100',
                'image' => 'img/Logoyayasan.png',
            ],
            [
                'title' => 'Kesehatan Gratis',
                'desc' => 'Pemeriksaan kesehatan dan pengobatan gratis untuk masyarakat kurang mampu.',
                'icon' => 'fa-solid fa-notes-medical',
                'color' => 'bg-pink-100',
                'image' => 'img/Logoyayasan.png',
            ],
        ];
        return view('pages.program', compact('programs'));
    }
}
