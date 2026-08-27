<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@alphagelato.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        // Settings
        $settings = [
            'brand_name' => 'Alpha Gelato',
            'brand_tagline' => 'Every Scoop, Pure Happiness',
            'brand_description' => 'Premium ice cream, falooda, and shakes crafted with love and the finest ingredients.',
            'contact_phone' => '0309-8671163',
            'contact_email' => 'info@alphagelato.com',
            'contact_address' => 'Lahore, Pakistan',
            'hours_weekday' => '12:00 PM - 11:00 PM',
            'hours_weekend' => '12:00 PM - 12:00 AM',
            'hours_sunday' => '2:00 PM - 11:00 PM',
            'social_facebook' => '#',
            'social_instagram' => '#',
            'social_whatsapp' => '#',
            'social_tiktok' => '#',
            'social_twitter' => '',
            'social_linkedin' => '',
            'social_youtube' => '',
            'social_pinterest' => '',
            'hero_title' => 'Every Scoop, Pure Happiness',
            'hero_subtitle' => 'Premium Gelato & Desserts',
            'hero_description' => 'Indulge in our handcrafted gelato, rich faloodas, and creamy shakes. Made with premium ingredients and served with love.',
            'about_title' => 'Crafted with Passion, Served with Love',
            'about_description' => 'At Alpha Gelato, we believe in creating moments of pure joy through every scoop. Our artisanal gelato is made fresh daily using the finest ingredients sourced from around the world.',
            'currency_symbol' => 'Rs.',
        ];

        foreach ($settings as $key => $value) {
            Setting::create(['key' => $key, 'value' => $value]);
        }

        // Categories
        $categories = [
            ['name' => 'Ice Cream', 'slug' => 'ice-cream', 'icon' => '🍨', 'description' => 'Handcrafted gelato in dozens of flavors, from classic vanilla to exotic paan.', 'color' => 'from-pink-500 to-rose-600', 'is_featured' => true, 'sort_order' => 1],
            ['name' => 'Falooda', 'slug' => 'falooda', 'icon' => '🥤', 'description' => 'Traditional falooda with rose syrup, vermicelli, jelly, fruits, and ice cream.', 'color' => 'from-purple-500 to-indigo-600', 'is_featured' => true, 'sort_order' => 2],
            ['name' => 'Shakes', 'slug' => 'shakes', 'icon' => '🧋', 'description' => 'Thick, creamy milkshakes topped with whipped cream and premium toppings.', 'color' => 'from-amber-500 to-orange-600', 'is_featured' => true, 'sort_order' => 3],
            ['name' => 'Kulfi', 'slug' => 'kulfi', 'icon' => '🍧', 'description' => 'Authentic desi kulfi made with slow-cooked condensed milk and real nuts.', 'color' => 'from-emerald-500 to-teal-600', 'is_featured' => true, 'sort_order' => 4],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Products
        $products = [
            ['name' => 'Strawberry Gelato', 'short_description' => 'Fresh strawberry gelato made with real berries', 'description' => 'Our signature strawberry gelato is crafted with hand-picked fresh strawberries, blended into a creamy, smooth base. Every scoop bursts with natural berry flavor that will transport you to a summer garden.', 'price' => 350, 'category' => 'Ice Cream', 'is_active' => true, 'is_featured' => true, 'image_path' => 'products/strawberry.jpg'],
            ['name' => 'Chocolate Shake', 'short_description' => 'Rich and creamy chocolate milkshake', 'description' => 'A luxuriously thick chocolate milkshake made with premium Belgian chocolate and fresh cream. Topped with whipped cream and chocolate sprinkles for the ultimate indulgence.', 'price' => 450, 'category' => 'Shakes', 'is_active' => true, 'is_featured' => true, 'image_path' => 'products/chocolate-shake.jpg'],
            ['name' => 'Royal Falooda', 'short_description' => 'Traditional falooda with a royal twist', 'description' => 'A grand fusion of rose syrup, vermicelli, basil seeds, jelly, fresh fruits, nuts, and creamy ice cream. Served in a tall glass, our Royal Falooda is a dessert experience like no other.', 'price' => 550, 'category' => 'Falooda', 'is_active' => true, 'is_featured' => true, 'image_path' => 'products/falooda.jpg'],
            ['name' => 'Pista Kulfi', 'short_description' => 'Traditional pistachio kulfi on a stick', 'description' => 'Authentic desi kulfi loaded with real pistachios, cardamom, and slow-cooked condensed milk. A frozen treat that celebrates our rich culinary heritage.', 'price' => 200, 'category' => 'Kulfi', 'is_active' => true, 'is_featured' => false, 'image_path' => 'products/kulfi.jpg'],
            ['name' => 'Matka Ice Cream', 'short_description' => 'Clay pot ice cream with jelly and nuts', 'description' => 'Creamy ice cream served in a traditional clay pot (matka), topped with colorful jelly cubes, crunchy almonds, and drizzled with rose syrup. A nostalgic treat with a gourmet twist.', 'price' => 400, 'category' => 'Ice Cream', 'is_active' => true, 'is_featured' => true, 'image_path' => 'products/matka.jpg'],
            ['name' => 'Mint Chocolate Scoop', 'short_description' => 'Refreshing mint with chocolate chips', 'description' => 'Cool, refreshing mint gelato studded with rich dark chocolate chips. The perfect balance of fresh and indulgent in every scoop.', 'price' => 300, 'category' => 'Ice Cream', 'is_active' => true, 'is_featured' => false, 'image_path' => 'products/mint-choc.jpg'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
