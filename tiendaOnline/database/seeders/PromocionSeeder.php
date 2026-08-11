<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Promocion;

class PromocionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Promocion::create([
            'nombre' => 'Black Friday',
            'url_banner' => 'images/Banner/black-friday-sale-banner.webp',
            'valor' => 5.00, // 5% de descuento
            'activa' => true,
        ]);

        Promocion::create([
            'nombre' => 'Black Friday',
            'url_banner' => 'images/Banner/black-friday-sale-banner.webp',
            'valor' => 10.00, // 10% de descuento
            'activa' => true,
        ]);

        Promocion::create([
            'nombre' => 'Black Friday',
            'url_banner' => 'images/Banner/black-friday-sale-banner.webp',
            'valor' => 15.00, // 15% de descuento
            'activa' => true,
        ]);

        Promocion::create([
            'nombre' => 'Black Friday',
            'url_banner' => 'images/Banner/black-friday-sale-banner.webp',
            'valor' => 20.00, // 20% de descuento
            'activa' => true,
        ]);

        Promocion::create([
            'nombre' => 'Cyber Monday',
            'url_banner' => 'images/Banner/ciber-monday-sale-banner.webp',
            'valor' => 5.00, // 5% de descuento
            'activa' => true,
        ]);

        Promocion::create([
            'nombre' => 'Cyber Monday',
            'url_banner' => 'images/Banner/ciber-monday-sale-banner.webp',
            'valor' => 10.00, // 10% de descuento
            'activa' => true,
        ]);

        Promocion::create([
            'nombre' => 'Cyber Monday',
            'url_banner' => 'images/Banner/ciber-monday-sale-banner.webp',
            'valor' => 15.00, // 15% de descuento
            'activa' => true,
        ]);

        Promocion::create([
            'nombre' => 'Cyber Monday',
            'url_banner' => 'images/Banner/ciber-monday-sale-banner.webp',
            'valor' => 20.00, // 20% de descuento
            'activa' => true,
        ]);

        Promocion::create([
            'nombre' => 'Rebajas de Verano',
            'url_banner' => 'images/Banner/summer-sale-banner.webp',
            'valor' => 15.00, // 15% de descuento
            'activa' => false, // Inactiva por defecto
        ]);

        Promocion::create([
            'nombre' => 'Rebajas de Verano',
            'url_banner' => 'images/Banner/summer-sale-banner.webp',
            'valor' => 30.00, // 30% de descuento
            'activa' => false, // Inactiva por defecto
        ]);

        Promocion::create([
            'nombre' => 'Navidad',
            'url_banner' => 'images/Banner/christmas-sale-banner.webp',
            'valor' => 13.00, // 13% de descuento
            'activa' => true,
        ]);

        Promocion::create([
            'nombre' => 'Navidad',
            'url_banner' => 'images/Banner/christmas-sale-banner.webp',
            'valor' => 17.00, // 17% de descuento
            'activa' => true,
        ]);

        Promocion::create([
            'nombre' => 'Navidad',
            'url_banner' => 'images/Banner/christmas-sale-banner.webp',
            'valor' => 24.00, // 24% de descuento
            'activa' => true,
        ]);
    }
}
