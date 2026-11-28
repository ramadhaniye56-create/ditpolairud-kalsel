<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'category', 'description', 'location',
        'activity_date', 'featured_image', 'status',
    ];

    protected function casts(): array
    {
        return ['activity_date' => 'date'];
    }

    public function media()
    {
        return $this->hasMany(Media::class);
    }
}
