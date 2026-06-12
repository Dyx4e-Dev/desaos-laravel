<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TourismPackage;
use App\Models\Homestay;
use App\Models\HomestayImage;
use App\Models\Booking;
use App\Models\Transaction;
use App\Models\QrTicket;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
        ]);

        TourismPackage::factory(10)->create();

        Homestay::factory(5)->create()->each(function ($homestay) {
            HomestayImage::factory(3)->create(['homestay_id' => $homestay->id]);
        });

        Booking::factory(20)->create()->each(function ($booking) {
            Transaction::factory()->create([
                'booking_id' => $booking->id,
                'subtotal' => $booking->total_price,
                'final_amount' => $booking->total_price,
            ]);

            if ($booking->status === 'confirmed' || $booking->status === 'completed') {
                QrTicket::factory()->create([
                    'booking_id' => $booking->id,
                ]);
            }
        });
    }
}
