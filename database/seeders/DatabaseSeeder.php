<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\Customer;
use App\Models\Menu;
use App\Models\Post;
use App\Models\Product;
use App\Models\Slider;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Demo content for local development. It creates an admin with a publicly
 * known password, so it refuses to run anywhere else.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('Demo data is for local use only. Run "php artisan shop:create-admin" instead.');
        }

        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Demo Admin', 'password' => 'password'],
        );

        if (Menu::exists() || Product::exists()) {
            $this->command?->warn('The shop already has content: demo products were not added.');

            return;
        }

        $this->seedCatalogue();
        $this->seedSliders();

        Post::create([
            'name' => 'Welcome to the shop',
            'parent_id' => 0,
            'description' => 'A sample post',
            'content' => '<p>Posts are managed in the admin area.</p>',
            'active' => 1,
        ]);

        $this->seedOrder();
    }

    protected function seedCatalogue(): void
    {
        $women = $this->category('Women');
        $men = $this->category('Men');
        $accessories = $this->category('Accessories');
        $watches = $this->category('Watches', $accessories);

        // name, category, price, sale price, number of the template image
        $products = [
            ['Esprit Ruffle Shirt', $women, 320000, 0, 1],
            ['Herschel Supply', $women, 650000, 520000, 2],
            ['Only Check Trouser', $men, 480000, 0, 3],
            ['Classic Trench Coat', $women, 1450000, 1190000, 4],
            ['Front Pocket Jumper', $women, 390000, 0, 5],
            ['Vintage Inspired Classic', $watches, 2350000, 0, 6],
            ['Shirt in Stretch Cotton', $women, 420000, 0, 7],
            ['Pieces Metallic Printed', $women, 360000, 290000, 8],
            ['Converse All Star Hi Plimsolls', $accessories, 990000, 0, 9],
            ['Femme T-Shirt in Stripe', $women, 250000, 0, 10],
            ['Herschel Travel Shirt', $men, 550000, 450000, 11],
            ['Leather Belt', $accessories, 280000, 0, 12],
            ['T-Shirt with Sleeve', $women, 180000, 0, 13],
            ['Pretty Little Thing', $women, 540000, 0, 14],
            ['Mini Silver Mesh Watch', $watches, 1860000, 1590000, 15],
            ['Square Neck Back', $women, 295000, 0, 16],
            ['Limited Edition Jacket', $men, 0, 0, 3],
            ['Everyday Crew T-Shirt', $men, 190000, 0, 11],
        ];

        foreach ($products as [$name, $category, $price, $salePrice, $image]) {
            Product::create([
                'name' => $name,
                'description' => 'Demo product. Replace it with your own in the admin area.',
                'content' => '<p>This is the detailed description of <strong>'.e($name).'</strong>.</p>',
                'menu_id' => $category->id,
                'price' => $price,
                'price_sale' => $salePrice,
                'active' => 1,
                'thumb' => sprintf('/template/images/product-%02d.jpg', $image),
            ]);
        }
    }

    protected function category(string $name, ?Menu $parent = null): Menu
    {
        return Menu::create([
            'name' => $name,
            'parent_id' => $parent->id ?? 0,
            'description' => '',
            'content' => '',
            'active' => 1,
        ]);
    }

    protected function seedSliders(): void
    {
        foreach (['New Season Collection', 'Jackets and Coats', 'Accessories'] as $index => $name) {
            Slider::create([
                'name' => $name,
                'url' => '/',
                'thumb' => sprintf('/template/images/slide-%02d.jpg', $index + 1),
                'sort_by' => 3 - $index,
                'active' => 1,
            ]);
        }
    }

    protected function seedOrder(): void
    {
        $customer = Customer::create([
            'name' => 'Demo Customer',
            'phone' => '0900000000',
            'address' => '1 Example Street',
            'email' => 'customer@example.com',
            'content' => 'Please call before delivery',
        ]);

        foreach (Product::where('price', '>', 0)->limit(2)->get() as $product) {
            Cart::create([
                'customer_id' => $customer->id,
                'product_id' => $product->id,
                'pty' => 2,
                'price' => $product->finalPrice(),
            ]);
        }
    }
}
