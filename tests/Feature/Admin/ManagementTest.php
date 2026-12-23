<?php

namespace Tests\Feature\Admin;

use App\Models\Cart;
use App\Models\Customer;
use App\Models\Menu;
use App\Models\Post;
use App\Models\Product;
use App\Models\Slider;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class ManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_every_page_renders_with_demo_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $paths = ['', '/menus/add', '/menus/list', '/posts/add', '/posts/list', '/products/add', '/products/list',
            '/sliders/add', '/sliders/list', '/customers',
            '/menus/edit/'.Menu::first()->id, '/posts/edit/'.Post::first()->id, '/products/edit/'.Product::first()->id,
            '/sliders/edit/'.Slider::first()->id, '/customers/view/'.Customer::first()->id];

        foreach ($paths as $path) {
            $this->get('/admin'.$path)->assertOk();
        }
    }

    public function test_demo_data_is_refused_in_production(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        $this->expectException(RuntimeException::class);

        (new DatabaseSeeder)->run();
    }

    public function test_categories_can_be_created_edited_and_deleted(): void
    {
        $this->post('/admin/menus/add', ['name' => 'Women', 'parent_id' => 0, 'active' => 1])->assertSessionHas('success');
        $menu = Menu::sole();

        $this->post('/admin/menus/add', ['name' => 'Shoes', 'parent_id' => $menu->id, 'active' => 1]);
        $this->post("/admin/menus/edit/{$menu->id}", ['name' => 'Ladies', 'parent_id' => 0, 'active' => 0])
            ->assertRedirect('/admin/menus/list');
        $this->assertDatabaseHas('menus', ['id' => $menu->id, 'name' => 'Ladies', 'parent_id' => 0, 'active' => 0]);

        $this->post("/admin/menus/edit/{$menu->id}", ['name' => 'Ladies', 'parent_id' => $menu->id, 'active' => 1])
            ->assertSessionHasErrors('parent_id');

        $this->deleteJson('/admin/menus/destroy', ['id' => $menu->id])->assertJson(['error' => false]);
        $this->assertDatabaseCount('menus', 0);
        $this->deleteJson('/admin/menus/destroy', ['id' => $menu->id])->assertJson(['error' => true]);
    }

    public function test_the_edit_form_keeps_a_top_level_category_at_the_top(): void
    {
        $menu = Menu::factory()->create(['id' => 42]);
        Menu::factory()->create(['name' => 'Another']);

        $this->get("/admin/menus/edit/{$menu->id}")
            ->assertSee('<option value="0">Top level</option>', false)
            ->assertDontSee('value="'.$menu->id.'"', false);
    }

    public function test_posts_can_be_created_edited_and_deleted(): void
    {
        $this->post('/admin/posts/add', ['name' => 'News', 'active' => 1])->assertSessionHas('success');
        $post = Post::sole();

        $this->post("/admin/posts/edit/{$post->id}", ['name' => 'Sale', 'parent_id' => 0, 'active' => 1])
            ->assertRedirect('/admin/posts/list');
        $this->assertDatabaseHas('posts', ['name' => 'Sale']);

        $this->deleteJson('/admin/posts/destroy', ['id' => $post->id])->assertJson(['error' => false]);
        $this->assertDatabaseCount('posts', 0);
    }

    public function test_the_product_form_offers_categories(): void
    {
        $menu = Menu::factory()->create(['name' => 'Women']);

        $this->get('/admin/products/add')->assertSee('<option value="'.$menu->id.'" >Women</option>', false);
    }

    public function test_products_can_be_created_edited_and_deleted(): void
    {
        $menu = Menu::factory()->create();
        $data = ['name' => 'Coat', 'menu_id' => $menu->id, 'price' => 200, 'thumb' => '/a.jpg', 'active' => 0];

        $this->post('/admin/products/add', $data)->assertSessionHas('success');
        $product = Product::sole();
        $this->assertSame(0, (int) $product->active);
        $this->assertSame(0, (int) $product->price_sale);

        $this->post("/admin/products/edit/{$product->id}", ['price_sale' => 150] + $data)
            ->assertRedirect('/admin/products/list');
        $this->assertSame(150, $product->fresh()->finalPrice());

        $this->deleteJson('/admin/products/destroy', ['id' => $product->id])->assertJson(['error' => false]);
        $this->assertDatabaseCount('products', 0);
    }

    public function test_invalid_products_are_rejected(): void
    {
        $data = ['name' => 'Coat', 'menu_id' => 0, 'price' => 200, 'thumb' => '/a.jpg', 'active' => 1];

        foreach (['name' => '', 'menu_id' => 999, 'price' => -1, 'price_sale' => 200, 'thumb' => '', 'active' => ''] as $field => $value) {
            $this->post('/admin/products/add', [$field => $value] + $data)->assertSessionHasErrors($field);
        }

        $this->assertDatabaseCount('products', 0);
    }

    public function test_deleting_a_slider_removes_its_uploaded_image(): void
    {
        Storage::fake('public');
        $url = $this->postJson('/admin/upload/services', ['file' => UploadedFile::fake()->image('slide.jpg')])->json('url');
        $path = str_replace('/storage/', '', $url);
        Storage::disk('public')->assertExists($path);

        $this->post('/admin/sliders/add', ['name' => 'Slide', 'url' => 'javascript:alert(1)', 'thumb' => $url, 'sort_by' => 1, 'active' => 1])
            ->assertSessionHasErrors('url');
        $this->post('/admin/sliders/add', ['name' => 'Slide', 'url' => '/', 'thumb' => $url, 'sort_by' => 1, 'active' => 1])
            ->assertSessionHas('success');

        $this->deleteJson('/admin/sliders/destroy', ['id' => Slider::sole()->id])->assertJson(['error' => false]);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_only_images_can_be_uploaded(): void
    {
        Storage::fake('public');
        // Laravel's fake files report a type based on their name, so use a real one here.
        $script = tempnam(sys_get_temp_dir(), 'upload');
        file_put_contents($script, '<?php echo 1;');

        $files = [
            new UploadedFile($script, 'shell.php', 'image/jpeg', null, true),
            new UploadedFile($script, 'fake.jpg', 'image/jpeg', null, true),
            UploadedFile::fake()->image('large.jpg')->size(5000),
        ];
        foreach ($files as $file) {
            $this->postJson('/admin/upload/services', ['file' => $file])->assertUnprocessable();
        }
        $this->postJson('/admin/upload/services')->assertUnprocessable();
        unlink($script);

        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_orders_can_be_viewed_after_a_product_is_deleted_and_can_be_removed(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        Cart::create(['customer_id' => $customer->id, 'product_id' => $product->id, 'pty' => 1, 'price' => 100]);
        $product->delete();

        $this->get("/admin/customers/view/{$customer->id}")->assertOk()->assertSee('Deleted product #'.$product->id);

        $this->deleteJson('/admin/customers/destroy', ['id' => $customer->id])->assertJson(['error' => false]);
        $this->assertDatabaseCount('customers', 0);
        $this->assertDatabaseCount('carts', 0);
    }
}
