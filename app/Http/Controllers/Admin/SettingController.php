<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'app_name' => Setting::get('app_name', 'Agenda Balikpapan'),
            'app_description' => Setting::get('app_description', 'Aplikasi agenda terlengkap untuk warga Kota Bersih.'),
            'footer_text' => Setting::get('footer_text', '© 2024 Agenda Balikpapan. Dibuat untuk Kota Nyaman.'),
            'contact_email' => Setting::get('contact_email', 'admin@balikpapan.go.id'),
            'contact_phone' => Setting::get('contact_phone', ''),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'required|string|max:255',
            'app_description' => 'nullable|string',
            'footer_text' => 'nullable|string',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value);
        }

        return back()->with('success', 'Pengaturan website berhasil diperbarui!');
    }
}