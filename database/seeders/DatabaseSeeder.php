<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Customer User',
                'password' => Hash::make('user@123'),
                'is_admin' => false,
                'email_verified_at' => now(),
            ]
        );

        $categories = collect([
            ['name' => 'Supercars', 'description' => 'High-performance exotic machines built for speed and thrill.'],
            ['name' => 'Hypercars', 'description' => 'The ultimate expression of automotive engineering and exclusivity.'],
            ['name' => 'Sports Cars', 'description' => 'Agile, powerful, and designed for the driving enthusiast.'],
            ['name' => 'Luxury GT', 'description' => 'Grand tourers that blend breathtaking performance with refined comfort.'],
            ['name' => 'Electric', 'description' => 'Cutting-edge electric supercars redefining the future of speed.'],
            ['name' => 'SUV Performance', 'description' => 'Supercar-powered SUVs for those who refuse to compromise.'],
        ])->map(function (array $item): Category {
            return Category::firstOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                ]
            );
        });

        Product::firstOrCreate(
            ['slug' => 'ferrari-sf90-stradale'],
            [
                'category_id' => $categories->firstWhere('name', 'Supercars')->id,
                'name' => 'Ferrari SF90 Stradale',
                'description' => 'A hybrid V8 marvel delivering 986 hp with all-wheel drive. The SF90 Stradale redefines what a Ferrari can be, combining electrification with the soul of a thoroughbred Italian supercar.',
                'short_description' => '986 hp hybrid V8 supercar with AWD.',
                'price' => 524815,
                'sale_price' => 498000,
                'stock' => 3,
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        Product::firstOrCreate(
            ['slug' => 'lamborghini-revuelto'],
            [
                'category_id' => $categories->firstWhere('name', 'Hypercars')->id,
                'name' => 'Lamborghini Revuelto',
                'description' => 'The first HPEV (High Performance Electrified Vehicle) from Lamborghini. A 1001 hp V12 hybrid beast that honors the tradition of the Countach while pushing into the future.',
                'short_description' => '1001 hp V12 hybrid hypercar.',
                'price' => 608358,
                'stock' => 2,
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        Product::firstOrCreate(
            ['slug' => 'porsche-911-gt3-rs'],
            [
                'category_id' => $categories->firstWhere('name', 'Sports Cars')->id,
                'name' => 'Porsche 911 GT3 RS',
                'description' => 'Track-focused brilliance with a naturally aspirated 4.0L flat-six that screams to 9000 rpm. The GT3 RS is the ultimate driver\'s car, engineered for lap records.',
                'short_description' => '525 hp naturally aspirated track weapon.',
                'price' => 241700,
                'stock' => 5,
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        Product::firstOrCreate(
            ['slug' => 'aston-martin-dbs'],
            [
                'category_id' => $categories->firstWhere('name', 'Luxury GT')->id,
                'name' => 'Aston Martin DBS',
                'description' => 'A grand tourer with a 715 hp twin-turbo V12 wrapped in a handcrafted aluminum body. The DBS is the perfect blend of British elegance and brute force.',
                'short_description' => '715 hp V12 grand tourer.',
                'price' => 316300,
                'stock' => 4,
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        Product::firstOrCreate(
            ['slug' => 'rimac-nevera'],
            [
                'category_id' => $categories->firstWhere('name', 'Electric')->id,
                'name' => 'Rimac Nevera',
                'description' => 'The world\'s fastest production electric car. With 1914 hp and a 0-60 mph time of 1.74 seconds, the Nevera is a technological masterpiece from Croatia.',
                'short_description' => '1914 hp all-electric hypercar.',
                'price' => 2200000,
                'stock' => 1,
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        Product::firstOrCreate(
            ['slug' => 'lamborghini-urus-performante'],
            [
                'category_id' => $categories->firstWhere('name', 'SUV Performance')->id,
                'name' => 'Lamborghini Urus Performante',
                'description' => 'A supercar in SUV clothing. The Urus Performante packs a 657 hp twin-turbo V8 and sets the benchmark for performance SUVs with its track-focused dynamics.',
                'short_description' => '657 hp super SUV with track capability.',
                'price' => 268746,
                'sale_price' => 254000,
                'stock' => 6,
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        Product::firstOrCreate(
            ['slug' => 'mclaren-artura'],
            [
                'category_id' => $categories->firstWhere('name', 'Supercars')->id,
                'name' => 'McLaren Artura',
                'description' => 'McLaren\'s first series-production hybrid supercar. The Artura combines a twin-turbo V6 with an electric motor for 671 hp and instant throttle response.',
                'short_description' => '671 hp hybrid supercar with F1 heritage.',
                'price' => 237500,
                'stock' => 4,
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        Product::firstOrCreate(
            ['slug' => 'koenigsegg-jesko'],
            [
                'category_id' => $categories->firstWhere('name', 'Hypercars')->id,
                'name' => 'Koenigsegg Jesko',
                'description' => 'A 1600 hp hypercar designed to break speed records. The Jesko features a revolutionary 9-speed multi-clutch transmission and weighs just 1320 kg.',
                'short_description' => '1600 hp Swedish hypercar.',
                'price' => 2800000,
                'stock' => 1,
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        Product::firstOrCreate(
            ['slug' => 'ferrari-296-gtb'],
            [
                'category_id' => $categories->firstWhere('name', 'Sports Cars')->id,
                'name' => 'Ferrari 296 GTB',
                'description' => 'A mid-rear-engined two-seater that marks the return of the V6 in a Ferrari road car. The 296 GTB delivers 819 hp from its hybrid powertrain with sublime handling.',
                'short_description' => '819 hp V6 hybrid Ferrari.',
                'price' => 341000,
                'stock' => 3,
                'is_featured' => false,
                'is_active' => true,
            ]
        );

        Product::firstOrCreate(
            ['slug' => 'bugatti-mistral'],
            [
                'category_id' => $categories->firstWhere('name', 'Hypercars')->id,
                'name' => 'Bugatti Mistral',
                'description' => 'The world\'s fastest roadster, powered by the legendary 1600 hp quad-turbo W16 engine. A tribute to Bugatti\'s iconic engine with the roof off.',
                'short_description' => '1600 hp W16 open-top hypercar.',
                'price' => 5000000,
                'stock' => 1,
                'is_featured' => false,
                'is_active' => true,
            ]
        );
    }
}
