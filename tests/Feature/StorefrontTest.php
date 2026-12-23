<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Product;
use App\Models\Slider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_works_with_an_empty_database(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_home_page_shows_active_content_only(): void
    {
        $menu = Menu::factory()->create(['name' => 'Women']);
        Slider::factory()->create(['name' => 'Visible slide']);
        Slider::factory()->create(['name' => 'Hidden slide', 'active' => 0]);
        Product::factory()->create(['name' => 'Visible product', 'menu_id' => $menu->id]);
        Product::factory()->create(['name' => 'Hidden product', 'active' => 0, 'menu_id' => $menu->id]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Visible slide')
            ->assertDontSee('Hidden slide')
            ->assertSee('Visible product')
            ->assertDontSee('Hidden product');
    }

    public function test_category_banners_link_to_an_existing_page(): void
    {
        $menu = Menu::factory()->create(['name' => 'Women']);

        $this->get('/')->assertDontSee('/danh-muc/');
        $this->get("/category/{$menu->id}-women.html")->assertOk()->assertSee('Women');
    }

    public function test_the_mini_cart_is_empty_until_something_is_added(): void
    {
        Product::factory()->create();

        $this->get('/')->assertDontSee('header-cart-item-name');
    }

    public function test_more_products_are_loaded_page_by_page(): void
    {
        $menu = Menu::factory()->create();
        foreach (range(1, 17) as $number) {
            Product::factory()->create(['name' => "Item-{$number}-end", 'menu_id' => $menu->id]);
        }

        $this->postJson('/services/load-product', ['page' => 1])
            ->assertOk()
            ->assertSee('Item-1-end')
            ->assertDontSee('Item-17-end');
        $this->postJson('/services/load-product', ['page' => 2])->assertExactJson(['html' => '']);
        $this->postJson('/services/load-product', ['page' => -1])->assertUnprocessable();
    }

    public function test_category_page_sorts_by_the_price_customers_pay(): void
    {
        $menu = Menu::factory()->create();
        Product::factory()->create(['name' => 'Regular', 'price' => 200, 'menu_id' => $menu->id]);
        Product::factory()->create(['name' => 'Discounted', 'price' => 500, 'price_sale' => 100, 'menu_id' => $menu->id]);

        $url = "/category/{$menu->id}-any.html";
        $this->get($url.'?price=asc')->assertSeeInOrder(['Discounted', 'Regular']);
        $this->get($url.'?price=desc')->assertSeeInOrder(['Regular', 'Discounted']);
        $this->get($url.'?price=anything')->assertOk();
    }

    public function test_product_page(): void
    {
        $product = Product::factory()->create(['name' => 'Trench Coat']);

        $this->get("/product/{$product->id}-trench-coat.html")
            ->assertOk()
            ->assertSee('Trench Coat')
            ->assertSee('action="/add-cart"', false);
    }

    public function test_product_page_without_a_category(): void
    {
        $product = Product::factory()->create(['menu_id' => 0]);

        $this->get("/product/{$product->id}-any.html")->assertOk();
    }

    public function test_inactive_products_and_categories_are_not_found(): void
    {
        $product = Product::factory()->create(['active' => 0]);
        $menu = Menu::factory()->create(['active' => 0]);

        $this->get("/product/{$product->id}-any.html")->assertNotFound();
        $this->get("/category/{$menu->id}-any.html")->assertNotFound();
    }
}
