<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    /**
     * KOLOM YANG BOLEH DIISI SECARA MASSAL (MASS ASSIGNMENT)
     * PASTIKAN NAMA FIELD SAMA PERSIS DENGAN CONTROLLER & VIEW
     */
    protected $fillable = [
        'name', 
        'address', 
        'google_maps_link', // UBAH DARI map_link MENJADI google_maps_link
        'latitude',         // WAJIB ADA AGAR KOORDINAT BISA DISIMPAN
        'longitude',        // WAJIB ADA AGAR KOORDINAT BISA DISIMPAN
    ];

    /**
     * RELASI: Satu Lokasi bisa dipakai oleh banyak Agenda/Event
     */
    public function events()
    {
        return $this->hasMany(\App\Models\Event::class); 
    }
}