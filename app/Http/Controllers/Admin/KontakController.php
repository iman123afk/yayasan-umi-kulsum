<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kontak;
use libphonenumber\PhoneNumberUtil;
use libphonenumber\NumberParseException;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class KontakController extends Controller
{
    public function index()
    {
        $kontak = Kontak::first();
        return view('admin.kontak.index', compact('kontak'));
    }

    public function edit()
    {
        $kontak = Kontak::first();
        if ($kontak) {
            // Ambil data array dari JSON jika sudah ada
            $kontak->telepon = $kontak->telepon ? json_decode($kontak->telepon, true) : [''];
            $kontak->wa = $kontak->wa ? json_decode($kontak->wa, true) : [''];
            $kontak->email = $kontak->email ? json_decode($kontak->email, true) : [''];
        } else {
            $kontak = new Kontak();
            $kontak->telepon = [''];
            $kontak->wa = [''];
            $kontak->email = [''];
        }
        return view('admin.kontak.edit', compact('kontak'));
    }

    public function update(Request $request)
    {
        $kontak = Kontak::first();

        $request->validate([
            'telepon.*' => 'nullable|string',
            'wa.*' => 'nullable|string',
            'email.*' => 'nullable|email',
        ], [
            'email.*.email' => 'Format email tidak valid',
        ]);

        $data = $request->only(['alamat', 'jam_layanan', 'maps_url']);
        $data['telepon'] = json_encode(array_filter($request->telepon ?? []));
        $data['wa'] = json_encode(array_filter($request->wa ?? []));
        $data['email'] = json_encode(array_filter($request->email ?? []));

        $old = $kontak ? $kontak->only(['alamat', 'telepon', 'wa', 'email', 'jam_layanan', 'maps_url']) : [];
        $changes = [];
        $new = [
            'alamat' => $data['alamat'] ?? '',
            'telepon' => $data['telepon'] ?? '',
            'wa' => $data['wa'] ?? '',
            'email' => $data['email'] ?? '',
            'jam_layanan' => $data['jam_layanan'] ?? '',
            'maps_url' => $data['maps_url'] ?? '',
        ];
        foreach ($old as $key => $value) {
            if (($new[$key] ?? null) != $value) {
                $changes[] = ucfirst(str_replace('_', ' ', $key)) . ': "' . $value . '" → "' . ($new[$key] ?? '') . '"';
            }
        }
        $desc = $changes ? 'Mengubah pengaturan kontak (' . implode(', ', $changes) . ')' : 'Mengubah pengaturan kontak';

        if ($kontak) {
            $kontak->update($data);
        } else {
            Kontak::create($data);
        }

        ActivityLog::create([
            'type' => 'kontak',
            'action' => 'update',
            'description' => $desc,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('admin.kontak.index')->with('success', 'Kontak berhasil diupdate');
    }
}
