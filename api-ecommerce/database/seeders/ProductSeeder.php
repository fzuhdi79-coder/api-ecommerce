<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // IP Laptop//
        // IP Wifi Kampus PPNS 
        $baseUrl = "http://172.20.10.3:8000/gambar/";  
        
        // IP Wifi Rumah Surabaya
        //$baseUrl = "http://192.168.1.14:8000/gambar";

        
        $products = [
            [
                'title' => 'ESP32 DevKit V1',
                'description' => 'ESP32 DevKit V1 adalah papan pengembangan...',
                'price' => 75000,
                'image' => $baseUrl . 'esp32.jpg',
                'category' => 'Elektronik',
                'stock' => 10
            ],
            [
                'title' => 'Driver Motor L298N',
                'description' => 'Driver motor L298N merupakan modul driver motor DC...',
                'price' => 15000,
                'image' => $baseUrl . 'l298n-motor-driver.jpg',
                'category' => 'Elektronik',
                'stock' => 15
            ],
            [
                'title' => 'Sensor MPU 6050',
                'description' => 'Sensor MPU6050 adalah modul yang menggabungkan...',
                'price' => 30000,
                'image' => $baseUrl . 'sensor-mpu6050.jpg',  // Pakai tanda hubung
                'category' => 'Elektronik',
                'stock' => 20
            ],
            [
                'title' => 'Sensor Ultrasonik HC-SR04',
                'description' => 'Sensor Ultrasonik HC-SR04 adalah sensor jarak...',
                'price' => 12000,
                'image' => $baseUrl . 'sensor-ultrasonic.jpg',  // Pakai tanda hubung
                'category' => 'Elektronik',
                'stock' => 30
            ],
            [
                'title' => 'Stepdown LM2596',
                'description' => 'Modul Step Down LM2596 berfungsi untuk menurunkan tegangan...',
                'price' => 7500,
                'image' => $baseUrl . 'stepdown-dc-to-dc.jpg',  // Pakai tanda hubung
                'category' => 'Elektronik',
                'stock' => 12
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('✅ ' . count($products) . ' produk berhasil ditambahkan!');
    }
}