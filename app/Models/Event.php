<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Event extends Model {
    protected $fillable = ['title', 'slug', 'description', 'event_date', 'start_time', 'category_id', 'location_id', 'image', 'is_active'];
    
    public function category() { return $this->belongsTo(Category::class); }
    public function location() { return $this->belongsTo(Location::class); }
}