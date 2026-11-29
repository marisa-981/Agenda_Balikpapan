<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str; // WAJIB ADA INI BIAR BISA BUAT SLUG OTOMATIS

class Category extends Model
{
    protected $fillable = ['name', 'slug'];

    /**
     * RELASI: Satu Kategori bisa dipakai oleh banyak Agenda/Event
     */
    public function events()
    {
        return $this->hasMany(Event::class);
    }

    /**
     * METHOD BOOT: Jalan otomatis setiap kali data kategori dibuat
     * Fungsinya: Generate slug dari nama kategori secara otomatis
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            // Kalau slug belum diisi, otomatis bikin dari nama
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }
}