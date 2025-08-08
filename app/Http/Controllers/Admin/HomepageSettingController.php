<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HomepageSetting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;

class HomepageSettingController extends Controller
{
    public function index()
    {
        $settings = HomepageSetting::firstOrCreate([], [
            'title' => 'Selamat Datang Di DPC Gerindra Kab.Wonosobo',
            'subtitle' => 'Mempertahankan kedaulatan dan tegaknya Negara Kesatuan Republik Indonesia yang berdasarkan Pancasila dan Undang-Undang Dasar 1945 yang ditetapkan pada tanggal 18 Agustus 1945.',
            'button_one_text' => 'Gerindra Pusat',
            'button_one_url' => '#',
            'button_two_text' => 'Kontak Me',
            'button_two_url' => '/kontak',
        ]);
        return view('admin.homepage.index', compact('settings'));
    }

    public function edit()
    {
        $settings = HomepageSetting::firstOrCreate([], [
            'title' => 'Selamat Datang Di DPC Gerindra Kab.Wonosobo',
            'subtitle' => 'Mempertahankan kedaulatan dan tegaknya Negara Kesatuan Republik Indonesia yang berdasarkan Pancasila dan Undang-Undang Dasar 1945 yang ditetapkan pada tanggal 18 Agustus 1945.',
            'button_one_text' => 'Gerindra Pusat',
            'button_one_url' => '#',
            'button_two_text' => 'Kontak Me',
            'button_two_url' => '/kontak',
        ]);
        return view('admin.homepage.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = HomepageSetting::firstOrFail();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'required|string',
            'title_highlight_color' => [
                'required',
                'string',
                'regex:/^#([a-fA-F0-9]{6}|[a-fA-F0-9]{3})$/'
            ],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'button_one_text' => 'nullable|string|max:255',
            'button_one_url' => 'nullable|string|max:255',
            'button_two_text' => 'nullable|string|max:255',
            'button_two_url' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            if ($settings->image && Storage::disk('public')->exists($settings->image)) {
                Storage::disk('public')->delete($settings->image);
            }
            $validated['image'] = $request->file('image')->store('homepage', 'public');
        }

        $old = $settings->only([
            'title', 'subtitle', 'title_highlight_color', 'button_one_text', 'button_one_url', 'button_two_text', 'button_two_url'
        ]);
        $changes = [];
        foreach ($old as $key => $value) {
            if (($validated[$key] ?? null) != $value) {
                $changes[] = ucfirst(str_replace('_', ' ', $key)) . ': "' . $value . '" → "' . ($validated[$key] ?? '') . '"';
            }
        }
        $desc = $changes ? 'Mengubah pengaturan beranda (' . implode(', ', $changes) . ')' : 'Mengubah pengaturan beranda';

        $settings->update($validated);

        ActivityLog::create([
            'type' => 'beranda',
            'action' => 'update',
            'description' => $desc,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('admin.homepage.edit')->with('success', 'Pengaturan beranda berhasil diperbarui.');
    }

    
}
