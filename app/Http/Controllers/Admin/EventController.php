<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * 1. Tampilkan daftar agenda (SUDAH TERMASUK $categories)
     */
    public function index()
    {
        // Ambil semua kategori untuk filter dropdown
        $categories = Category::all(); 
        
        // Ambil data event dengan relasi category & location
        $events = Event::with(['category', 'location'])
                       ->latest('event_date')
                       ->paginate(10);
        
        // Kirim kedua variabel ke view
        return view('admin.events.index', compact('events', 'categories'));
    }

    /**
     * 2. Tampilkan form tambah agenda
     */
    public function create()
    {
        $categories = Category::all();
        $locations = Location::all();
        return view('admin.events.create', compact('categories', 'locations'));
    }

    /**
     * 3. Simpan agenda baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'event_date'  => 'required|date',
            'start_time'  => 'required',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // Upload gambar jika ada
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        // Generate slug otomatis
        $validated['slug'] = \Str::slug($validated['title']) . '-' . time();

        Event::create($validated);

        return redirect()->route('admin.events.index')
                         ->with('success', 'Agenda berhasil ditambahkan!');
    }

    /**
     * 4. Tampilkan form edit agenda
     */
    public function edit(Event $event)
    {
        $categories = Category::all();
        $locations = Location::all();
        return view('admin.events.edit', compact('event', 'categories', 'locations'));
    }

    /**
     * 5. Update data agenda
     */
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'event_date'  => 'required|date',
            'start_time'  => 'required',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // Handle upload gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($event->image && Storage::disk('public')->exists($event->image)) {
                Storage::disk('public')->delete($event->image);
            }
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        $event->update($validated);

        return redirect()->route('admin.events.index')
                         ->with('success', 'Agenda berhasil diperbarui!');
    }

    /**
     * 6. Hapus agenda
     */
    public function destroy(Event $event)
    {
        // Hapus gambar dari storage
        if ($event->image && Storage::disk('public')->exists($event->image)) {
            Storage::disk('public')->delete($event->image);
        }
        
        $event->delete();
        
        return redirect()->route('admin.events.index')
                         ->with('success', 'Agenda berhasil dihapus.');
    }
}