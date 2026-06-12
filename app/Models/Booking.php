<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'booking_code',
        'customer_id',
        'tourism_package_id',
        'booking_date',
        'participants',
        'unit_price',
        'total_price',
        'status',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function tourismPackage()
    {
        return $this->belongsTo(TourismPackage::class);
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }

    public function qrTicket()
    {
        return $this->hasOne(QrTicket::class);
    }
}
