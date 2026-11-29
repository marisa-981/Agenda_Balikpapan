<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::orderBy('name', 'asc')->get();
        return view('admin.locations.index', compact('locations'));
    }

    public function create()
    {
        return view('admin.locations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255|unique:locations,name',
            'address'          => 'nullable|string',
            'google_maps_link' => 'nullable|url',
            'latitude'         => 'nullable|numeric|between:-90,90',
            'longitude'        => 'nullable|numeric|between:-180,180',
        ]);

        // --- LOGIKA PRIORITAS: INPUT MANUAL > PARSING LINK ---
        $lat = $validated['latitude'];   // Ambil dari input manual dulu
        $lng = $validated['longitude'];  // Ambil dari input manual dulu

        // Hanya lakukan parsing JIKA input manual kosong DAN ada link maps
        if ((is_null($lat) || is_null($lng)) && !empty($validated['google_maps_link'])) {
            $url = $validated['google_maps_link'];
            
            if (preg_match('/[?&]q=(-?\d+\.\d+),(-?\d+\.\d+)/', $url, $matches)) {
                $lat = $matches[1];
                $lng = $matches[2];
            } elseif (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $url, $matches)) {
                $lat = $matches[1];
                $lng = $matches[2];
            }
        }

        $validated['latitude'] = $lat;
        $validated['longitude'] = $lng;
        // -----------------------------------------------------

        Location::create($validated);

        return redirect()->route('admin.locations.index')
                         ->with('success', 'Lokasi berhasil ditambahkan beserta koordinat peta!');
    }

    public function edit(Location $location)
    {
        return view('admin.locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255|unique:locations,name,' . $location->id,
            'address'          => 'nullable|string',
            'google_maps_link' => 'nullable|url',
            'latitude'         => 'nullable|numeric|between:-90,90',
            'longitude'        => 'nullable|numeric|between:-180,180',
        ]);

        // --- LOGIKA PRIORITAS: INPUT MANUAL > DATA LAMA > PARSING LINK ---
        $lat = $validated['latitude'];   
        $lng = $validated['longitude'];  

        // Jika input manual kosong, gunakan data lama sebagai fallback
        if (is_null($lat)) $lat = $location->latitude;
        if (is_null($lng)) $lng = $location->longitude;

        // Baru coba parsing link JIKA masih belum ada koordinat sama sekali
        if ((is_null($lat) || is_null($lng)) && !empty($validated['google_maps_link'])) {
            $url = $validated['google_maps_link'];
            
            if (preg_match('/[?&]q=(-?\d+\.\d+),(-?\d+\.\d+)/', $url, $matches)) {
                $lat = $matches[1];
                $lng = $matches[2];
            } elseif (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $url, $matches)) {
                $lat = $matches[1];
                $lng = $matches[2];
            }
        }

        $validated['latitude'] = $lat;
        $validated['longitude'] = $lng;
        // ---------------------------------------------------------------

        $location->update($validated);

        return redirect()->route('admin.locations.index')
                         ->with('success', 'Lokasi dan koordinat berhasil diperbarui!');
    }

    public function destroy(Location $location)
    {
        if ($location->events()->count() > 0) {
            return back()->with('error', 'Lokasi tidak bisa dihapus karena masih memiliki acara aktif.');
        }

        $location->delete();
        
        return redirect()->route('admin.locations.index')
                         ->with('success', 'Lokasi berhasil dihapus.');
    }
}