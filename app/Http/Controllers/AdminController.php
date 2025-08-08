<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Halaman utama Dashboard Admin
    public function index()
    {
        return view('admin.dashboard');
    }

    // Halaman Beranda
    public function beranda()
    {
        return view('admin.beranda');
    }

    // Halaman Berita
    public function berita()
    {
        return view('admin.berita');
    }

    // Halaman Detail Berita
    public function detailBerita()
    {
        return view('admin.detailBerita');
    }

    // Halaman Galeri
    public function galeri()
    {
        return view('admin.galeri');
    }

    // Halaman Kontak
    public function kontak()
    {
        return view('admin.kontak');
    }

    // Halaman Lambang Partai
    public function lambangPartai()
    {
        return view('admin.lambangPartai');
    }

    // Halaman Mars Hymne
    public function marsHymne()
    {
        return view('admin.marsHymne');
    }

    // Halaman Program Aksi
    public function programAksi()
    {
        return view('admin.programAksi');
    }

    // Halaman Sejarah
    public function sejarah()
    {
        return view('admin.sejarah');
    }

    // Halaman Struktur
    public function struktur()
    {
        return view('admin.struktur');
    }

    // Halaman Sumpah Kader
    public function sumpahKader()
    {
        return view('admin.sumpahKader');
    }

    // Halaman Visi Misi
    public function visiMisi()
    {
        return view('admin.visiMisi');
    }
}
