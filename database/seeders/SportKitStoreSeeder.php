<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Admin;
use App\Models\StoreAdmin;
use App\Models\Store;
use App\Models\Category;
use App\Models\Product;
use Spatie\Permission\Models\Role;

class SportKitStoreSeeder extends Seeder

{

    public function run()

    {

        // Create Admin (Super Admin who can manage everything)

        $admin = Admin::create([

            'name' => 'System Administrator',

            'email' => 'admin@sportkit.com',

            'password' => Hash::make('password123'),

            'email_verified_at' => now()

        ]);


        // Create Store Owners
        $storeAdminRole = Role::firstOrCreate(['name' => 'store-admin', 'guard_name' => 'store-admin']);
        $storeOwners = [

            StoreAdmin::create([

                'first_name' => 'John',

                'last_name' => 'Doe',

                'email' => 'johndoe@sportkit.com',

                'password' => Hash::make('password123'),

                'phone_number' => '+1234567890',

                'status' => 'active',

                'email_verified_at' => now()

            ]),

            StoreAdmin::create([

                'first_name' => 'Jane',

                'last_name' => 'Smith',

                'email' => 'janesmith@sportkit.com',

                'password' => Hash::make('password123'),

                'phone_number' => '+0987654321',

                'status' => 'active',

                'email_verified_at' => now()

            ])

        ];

        // Assign store-admin role to each store admin

        foreach ($storeOwners as $storeAdmin) {

            $storeAdmin->assignRole($storeAdminRole);
        }
        // Create Categories

        $categories = [

            Category::create([

                'name' => 'Football Kits',

                'description' => 'Professional Football Jerseys and Shorts'

            ]),

            Category::create([

                'name' => 'Basketball Wear',

                'description' => 'Professional Basketball Jerseys and Shorts'

            ])

        ];


        // Create Stores for each Store Owner

        $stores = [

            Store::create([

                'name' => 'Sport Gear Pro',

                'store_admin_id' => $storeOwners[0]->id,

                'description' => 'Premium Sports Equipment Store'

            ]),

            Store::create([

                'name' => 'Athletic World',

                'store_admin_id' => $storeOwners[1]->id,

                'description' => 'Top-Quality Sports Apparel'

            ])

        ];


        // Create Products

        $products = [

            Product::create([

                'name' => 'Manchester United Home Kit',

                'category_id' => $categories[0]->id,

            ]),

            Product::create([

                'name' => 'Barcelona Away Kit',

                'category_id' => $categories[0]->id,

            ]),

            Product::create([

                'name' => 'Lakers Home Jersey',

                'category_id' => $categories[1]->id,

            ])

        ];


        // Attaching products to stores and handling images

        DB::transaction(function () use ($stores, $products) {

            foreach ($stores as $store) {

                foreach ($products as $product) {

                    // Attach product to store with custom attributes

                    $store->products()->attach($product->id, [

                        'description' => $this->getProductDescription($product->name),

                        'price' => $this->getProductPrice($product->name),

                        'quantity' => $this->getProductQuantity($product->name),

                    ]);


                    // Handle image upload

                    $this->handleProductImage($product, $store);
                }
            }
        });
    }


    // Handles product image uploads

    private function handleProductImage($product, $store)

    {

        // Construct image path

        $imagePath = public_path('images/' . $this->getImageFileName($product->name, $store->id));


        // Check if image file exists

        if (file_exists($imagePath)) {

            // Add to store-specific collection

            $storeCollectionName = 'store_' . $store->id . '_products';

            $product->addMedia($imagePath)

                ->toMediaCollection($storeCollectionName);


            // Add to general products collection

            $product->addMedia($imagePath)

                ->toMediaCollection('products');
        }
    }

    // Helper to get descriptions for products
    private function getProductDescription($productName)
    {
        $descriptions = [
            'Manchester United Home Kit' => 'Official Manchester United Home Kit - Season 2023/2024',
            'Barcelona Away Kit' => 'Official Barcelona Away Kit - Season 2023/2024',
            'Lakers Home Jersey' => 'Official Lakers Home Jersey - Player Edition',
        ];

        return $descriptions[$productName] ?? 'Default Product Description';
    }

    // Helper to get prices for products
    private function getProductPrice($productName)
    {
        $prices = [
            'Manchester United Home Kit' => 89.99,
            'Barcelona Away Kit' => 79.99,
            'Lakers Home Jersey' => 129.99,
        ];

        return $prices[$productName] ?? 0.00;
    }

    // Helper to get quantities for products
    private function getProductQuantity($productName)
    {
        $quantities = [
            'Manchester United Home Kit' => 50,
            'Barcelona Away Kit' => 30,
            'Lakers Home Jersey' => 20,
        ];

        return $quantities[$productName] ?? 0;
    }

    // Helper to get image file names
    private function getImageFileName($productName, $storeId)
    {
        $fileNames = [
            'Manchester United Home Kit' => 'manchester_united_kit_store' . $storeId . '.jpg',
            'Barcelona Away Kit' => 'barcelona_kit_store' . $storeId . '.jpg',
            'Lakers Home Jersey' => 'lakers_jersey_store' . $storeId . '.jpg',
        ];

        return $fileNames[$productName] ?? 'default.jpg';
    }
}
