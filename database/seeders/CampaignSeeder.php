<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Campaign;

class CampaignSeeder extends Seeder
{
    public function run(): void
    {
        $campaigns = [
            ['nama_produk' => 'Glow Serum', 'platform' => 'Instagram', 'durasi' => '30 Hari', 'biaya' => 1500000, 'gambar' => 'images/skincare.jpg'],
            ['nama_produk' => 'Urban Sneakers', 'platform' => 'TikTok', 'durasi' => '14 Hari', 'biaya' => 2000000, 'gambar' => 'images/sneakers.jpg'],
            ['nama_produk' => 'Fresh Drink', 'platform' => 'Facebook', 'durasi' => '21 Hari', 'biaya' => 1200000, 'gambar' => 'images/minuman.jpg'],
            ['nama_produk' => 'Elegant Perfume', 'platform' => 'Instagram', 'durasi' => '30 Hari', 'biaya' => 1750000, 'gambar' => 'images/parfum.jpg'],
            ['nama_produk' => 'Smart Gadget', 'platform' => 'YouTube', 'durasi' => '14 Hari', 'biaya' => 2500000, 'gambar' => 'images/gadget.jpg'],
            ['nama_produk' => 'Daily Wear', 'platform' => 'TikTok', 'durasi' => '30 Hari', 'biaya' => 1800000, 'gambar' => 'images/fashion.jpg'],
            ['nama_produk' => 'Sound Pro', 'platform' => 'YouTube', 'durasi' => '21 Hari', 'biaya' => 1600000, 'gambar' => 'images/headphone.jpg'],
            ['nama_produk' => 'Classic Watch', 'platform' => 'Instagram', 'durasi' => '14 Hari', 'biaya' => 1300000, 'gambar' => 'images/jam-tangan.jpg'],
            ['nama_produk' => 'Travel Bag', 'platform' => 'Facebook', 'durasi' => '30 Hari', 'biaya' => 1450000, 'gambar' => 'images/tas.jpg'],
            ['nama_produk' => 'Choco Snack', 'platform' => 'TikTok', 'durasi' => '21 Hari', 'biaya' => 1100000, 'gambar' => 'images/makanan.jpg'],
        ];

        foreach ($campaigns as $campaign) {
            Campaign::updateOrCreate(
                ['nama_produk' => $campaign['nama_produk']],
                $campaign
            );
        }
    }
}
