<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QrTicket extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'booking_id',
        'ticket_code',
        'qr_image_path',
        'status',
        'issued_at',
        'expired_at',
        'checked_in_at',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
            'expired_at' => 'datetime',
            'checked_in_at' => 'datetime',
        ];
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
