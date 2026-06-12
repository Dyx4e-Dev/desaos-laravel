<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HomestayImage extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'homestay_id',
        'image_path',
        'created_at',
    ];

    public function homestay()
    {
        return $this->belongsTo(Homestay::class);
    }
}
