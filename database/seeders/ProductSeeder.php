<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Seed the application's database with 10 realistic products.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Audífonos Inalámbricos ProSound X2',
                'description' => 'Audífonos over-ear con cancelación activa de ruido, 30 horas de batería y sonido Hi-Fi. Ideales para viajes y uso diario en la oficina.',
                'price' => 89990,
                'stock' => 25,
                'image_path' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name' => 'Smartwatch FitTrack Series 5',
                'description' => 'Reloj inteligente con monitor de ritmo cardíaco, GPS integrado, resistencia al agua 5ATM y hasta 7 días de autonomía.',
                'price' => 129990,
                'stock' => 18,
                'image_path' => 'https://images.unsplash.com/photo-1544117519-31a4b719223d?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name' => 'Mochila Urbana Nómada 25L',
                'description' => 'Mochila resistente al agua con compartimento acolchado para laptop de 15", puerto USB de carga y diseño ergonómico antirrobo.',
                'price' => 45990,
                'stock' => 30,
                'image_path' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name' => 'Cafetera Espresso Automática BrewMaster',
                'description' => 'Cafetera de 20 bares de presión con molinillo integrado, espumador de leche y pantalla táctil programable.',
                'price' => 189990,
                'stock' => 12,
                'image_path' => 'https://images.unsplash.com/photo-1517668808822-9ebb02f2a0e6?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name' => 'Lámpara de Escritorio LED Studio',
                'description' => 'Lámpara LED regulable con 5 temperaturas de color, brazo flexible y puerto de carga USB-C incorporado.',
                'price' => 24990,
                'stock' => 40,
                'image_path' => 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name' => 'Zapatillas Running AirFlex Pro',
                'description' => 'Zapatillas ultralivianas con suela de espuma reactiva y malla transpirable, diseñadas para largas distancias.',
                'price' => 69990,
                'stock' => 35,
                'image_path' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name' => 'Cámara Instantánea PixelSnap Mini',
                'description' => 'Cámara instantánea compacta con lente gran angular, flash automático y papel fotográfico incluido para 10 impresiones.',
                'price' => 59990,
                'stock' => 20,
                'image_path' => 'https://images.unsplash.com/photo-1495121605193-b116b5b9c5fe?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name' => 'Set de Cuchillos de Chef ForgeLine',
                'description' => 'Set de 5 cuchillos de acero inoxidable alemán con mango ergonómico y bloque de madera incluido.',
                'price' => 79990,
                'stock' => 15,
                'image_path' => 'https://images.unsplash.com/photo-1593618998160-e34014e67546?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name' => 'Silla Ergonómica de Oficina FlexSit',
                'description' => 'Silla con soporte lumbar ajustable, reposabrazos 4D y reclinación de 135° para largas jornadas de trabajo.',
                'price' => 149990,
                'stock' => 10,
                'image_path' => 'https://images.unsplash.com/photo-1580480055273-228ff5388ef8?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name' => 'Parlante Bluetooth Portátil WaveBoom',
                'description' => 'Parlante resistente al agua IPX7 con 360° de sonido envolvente, 12 horas de batería y modo fiesta para emparejar varios parlantes.',
                'price' => 39990,
                'stock' => 28,
                'image_path' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?auto=format&fit=crop&w=800&q=80',
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['slug' => Str::slug($product['name'])],
                [
                    'name' => $product['name'],
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                    'image_path' => $product['image_path'],
                    'is_active' => true,
                ]
            );
        }
    }
}
