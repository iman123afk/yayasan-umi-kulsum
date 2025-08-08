<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class BeritaController extends Controller
{
    public function index()
    {
        $request = request();
        $query = Berita::query();

        // Search functionality
        $search = $request->input('search');
        if ($search) {
            $query->where('judul', 'like', "%{$search}%");
        }

        // Date and time filter
        $dateFrom = $request->input('date_from');
        $timeFrom = $request->input('time_from');

        if ($dateFrom && $timeFrom) {
            $datetime = Carbon::parse($dateFrom . ' ' . $timeFrom);
            $query->whereDate('created_at', '=', $datetime->toDateString())
                  ->whereTime('created_at', '=', $datetime->toTimeString());
        } elseif ($dateFrom) {
            $query->whereDate('created_at', '=', $dateFrom);
        }

        $berita = $query->latest()->paginate(10);

        // Pass all variables to view
        return view('admin.berita.index', compact(
            'berita',
            'search',
            'dateFrom',
            'timeFrom'
        ));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120'
        ], [
            'gambar.max' => 'Maaf, ukuran file gambar yang Anda unggah melebihi 5MB. Silakan pilih file yang lebih kecil.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif.',
        ]);

        $gambar = $request->file('gambar');
        $gambarPath = $gambar->store('berita', 'public');

        Berita::create([
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul),
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambarPath
        ]);

        // Hapus cache total berita dan statistik
        Cache::forget('total_berita');
        Cache::forget('statistik_bulanan');
        Cache::forget('statistik_harian');
        Cache::forget('statistik_tahunan');

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil ditambahkan');
    }

    public function edit($slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();
        return view('admin.berita.edit', compact('berita'));
    }

    public function show($slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();
        return view('admin.berita.show', compact('berita'));
    }

    public function update(Request $request, $slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();

        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120'
        ], [
            'gambar.max' => 'Maaf, ukuran file gambar yang Anda unggah melebihi 5MB. Silakan pilih file yang lebih kecil.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif.',
        ]);

        $data = [
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul),
            'deskripsi' => $request->deskripsi
        ];

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($berita->gambar) {
                Storage::disk('public')->delete($berita->gambar);
            }
            // Upload gambar baru
            $gambar = $request->file('gambar');
            $data['gambar'] = $gambar->store('berita', 'public');
        }

        $berita->update($data);

        // Hapus cache total berita dan statistik
        Cache::forget('total_berita');
        Cache::forget('statistik_bulanan');
        Cache::forget('statistik_harian');
        Cache::forget('statistik_tahunan');

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil diperbarui');
    }

    public function destroy($slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();
        if ($berita->gambar) {
            Storage::disk('public')->delete($berita->gambar);
        }
        $berita->delete();

        // Hapus cache total berita dan statistik
        Cache::forget('total_berita');
        Cache::forget('statistik_bulanan');
        Cache::forget('statistik_harian');
        Cache::forget('statistik_tahunan');

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil dihapus');
    }
}
