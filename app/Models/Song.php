<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    use HasFactory;
    protected $fillable = [
    'category_id', 'title', 'composer', 'description', 'audio_url', 'cover_image'
    ];

    public function category()  { return $this->belongsTo(Category::class); }
    public function tutorials() { return $this->hasMany(Tutorial::class); }
    public function scores()    { return $this->hasMany(Score::class); }
}
