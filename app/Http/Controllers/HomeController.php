<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;
use App\Models\Location;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman depan (Homepage)
     */
    public function index(Request $request)
    {
        // Ambil data untuk filter
        $categories = Category::all();
        $locations = Location::all(); 
        
        // Query dasar event
        $query = Event::with(['category', 'location'])->latest('event_date');
        
        // 1. Filter Search (Judul Kegiatan)
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        
        // 2. Filter Kategori / OPD
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        
        // 3. Filter Lokasi
        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }
        
        // 4. Filter Tanggal Tunggal
        if ($request->filled('event_date')) {
            $query->whereDate('event_date', $request->event_date);
        }

        // 5. Filter Tanggal Awal
        if ($request->filled('date_start')) {
            $query->whereDate('event_date', '>=', $request->date_start);
        }

        // 6. Filter Tanggal Akhir
        if ($request->filled('date_end')) {
            $query->whereDate('event_date', '<=', $request->date_end);
        }
        
        // Eksekusi query dan pagination
        $events = $query->paginate(10);
        
        // Kirim data ke view
        return view('home.index', compact('events', 'categories', 'locations'));
    }

    /**
     * Tampilkan detail event
     */
    public function show($slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        return view('home.show', compact('event'));
    }

    /**
     * Tampilkan halaman Kalender Visual
     */
    public function calendar()
    {
        // Hapus 'end_time' karena kolom tersebut tidak ada di tabel events
        $events = Event::where('event_date', '>=', now()->subMonths(2))
                       ->get(['id', 'title', 'slug', 'event_date', 'start_time', 'category_id']);
                       
        return view('public.calendar', compact('events'));
    }

    /**
     * Tampilkan halaman Peta Sebaran Acara
     */
    public function map()
    {
        // ✅ PERBAIKAN: HAPUS FILTER TANGGAL AGAR SEMUA LOKASI MUNCUL
        // Ambil SEMUA event yang memiliki lokasi lengkap beserta koordinatnya
        $events = Event::with(['location'])
                       ->whereHas('location', function($q) {
                           $q->whereNotNull('latitude')->whereNotNull('longitude');
                       })
                       ->get();
                       
        return view('public.map', compact('events'));
    }
}