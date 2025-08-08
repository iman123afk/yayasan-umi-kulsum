<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Galeri;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Illuminate\Support\Facades\Log;


class GaleriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $request = request();
        $search = $request->search;
        $dateFrom = $request->date_from;
        $timeFrom = $request->time_from;

        $cacheKey = 'admin_galleries_' . md5(json_encode([
            'search' => $search,
            'dateFrom' => $dateFrom,
            'timeFrom' => $timeFrom,
            'page' => $request->page
        ]));

        $galeri = Cache::remember($cacheKey, 300, function () use ($search, $dateFrom, $timeFrom) {
            return Galeri::latest()
                ->when($search, function($query) use ($search) {
                    $query->where('title', 'like', '%' . $search . '%');
                })
                ->when($dateFrom, function($query) use ($dateFrom, $timeFrom) {
                    if ($timeFrom) {
                        $datetime = $dateFrom . ' ' . $timeFrom;
                        $query->whereRaw('DATE_FORMAT(created_at, "%Y-%m-%d %H:%i") = ?', [$datetime]);
                    } else {
                        $query->whereDate('created_at', $dateFrom);
                    }
                })
                ->select('id', 'title', 'keterangan', 'image_path', 'created_at', 'updated_at')
                ->paginate(25)
                ->withQueryString();
        });

        return view('admin.gallery.galeri', compact(
            'galeri',
            'search',
            'dateFrom',
            'timeFrom'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.gallery.create'); // Menampilkan form untuk menambah gambar
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'keterangan' => 'nullable|string',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120'
            ], [
                'image.max' => 'Maaf, ukuran file gambar yang Anda unggah melebihi 5MB. Silakan pilih file yang lebih kecil.',
                'image.required' => 'Silakan pilih gambar untuk diunggah.',
                'image.image' => 'File yang diunggah harus berupa gambar.',
                'image.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif.',
            ]);


            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $filename = time() . '_' . $originalName . '.webp';
                $path = 'galeri/' . $filename;

                // Kompres, resize, dan konversi ke webp
                $manager = new ImageManager(new GdDriver());
                $image = $manager->read($file->getRealPath());
                if ($image->width() > 1200) {
                    $image->resize(1200, null, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    });
                }
                $image->toWebp(quality: 75)->save(storage_path('app/public/' . $path));

                Galeri::create([
                    'title' => $request->title,
                    'keterangan' => $request->keterangan,
                    'image_path' => $path
                ]);

                Cache::flush();

                return redirect()->route('admin.galeri.index')
                    ->with('success', 'Galeri berhasil ditambahkan (otomatis dikonversi ke WebP)');
            }

            return back()->with('error', 'Gagal mengunggah gambar');
        } catch (\Exception $e) {
            Log::error('Galeri upload error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->with('error', 'Terjadi error saat upload: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $galeri = Galeri::findOrFail($id);
        return view('admin.gallery.edit', compact('galeri')); // Menampilkan form untuk mengedit gambar
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $galeri = Galeri::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120'
        ], [
            'image.max' => 'Maaf, ukuran file gambar yang Anda unggah melebihi 5MB. Silakan pilih file yang lebih kecil.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif.',
        ]);

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($galeri->image_path && Storage::disk('public')->exists($galeri->image_path)) {
                Storage::disk('public')->delete($galeri->image_path);
            }

            // Upload gambar baru dan konversi ke webp
            $file = $request->file('image');
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $filename = time() . '_' . $originalName . '.webp';
            $path = 'galeri/' . $filename;

            $manager = new ImageManager(new GdDriver());
            $image = $manager->read($file->getRealPath());
            if ($image->width() > 1200) {
                $image->resize(1200, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            }
            $image->toWebp(quality: 75)->save(storage_path('app/public/' . $path));

            $galeri->image_path = $path;
        }

        $galeri->title = $request->title;
        $galeri->keterangan = $request->keterangan;
        $galeri->save();

        // Hapus cache
        Cache::flush();

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Galeri berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);

        // Hapus file gambar
        if ($galeri->image_path && Storage::disk('public')->exists($galeri->image_path)) {
            Storage::disk('public')->delete($galeri->image_path);
        }

        // Hapus record dari database
        $galeri->delete();

        // Hapus cache
        Cache::flush();

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Galeri berhasil dihapus');
    }
}
