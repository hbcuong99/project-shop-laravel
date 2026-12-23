<?php

namespace Tests\Feature;

use App\Jobs\SendMail;
use App\Mail\OrderPlaced;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use RuntimeException;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    private const DETAILS = [
        'name' => 'An Nguyen',
        'phone' => '0900 000 000',
        'address' => '1 Example Street',
        'email' => 'an@example.com',
    ];

    public function test_adding_the_same_product_twice_adds_up_the_quantity(): void
    {
        $product = Product::factory()->create();

        $this->post('/add-cart', ['product_id' => $product->id, 'num-product' => 2])->assertRedirect('/carts');
        $this->post('/add-cart', ['product_id' => $product->id, 'num-product' => 3])
            ->assertSessionHas('carts', [$product->id => 5]);

        $this->get('/carts')->assertOk()->assertSee($product->name)->assertSee('500.000');
    }

    public function test_products_that_cannot_be_bought_are_rejected(): void
    {
        $inactive = Product::factory()->create(['active' => 0]);
        $withoutPrice = Product::factory()->create(['price' => 0]);
        $product = Product::factory()->create();

        foreach ([[$inactive->id, 1], [$withoutPrice->id, 1], [9999, 1], [$product->id, 0], [$product->id, -1]] as [$id, $quantity]) {
            $this->post('/add-cart', ['product_id' => $id, 'num-product' => $quantity])
                ->assertSessionHas('error')
                ->assertSessionMissing('carts');
        }
    }

    public function test_updating_quantities(): void
    {
        [$first, $second] = Product::factory()->count(2)->create();

        $this->withSession(['carts' => [$first->id => 1, $second->id => 1]])
            ->post('/update-cart', ['num_product' => [$first->id => 4, $second->id => 0, 9999 => 5]])
            ->assertRedirect('/carts')
            ->assertSessionHas('carts', [$first->id => 4]);
    }

    public function test_invalid_quantities_leave_the_cart_unchanged(): void
    {
        $product = Product::factory()->create();
        $carts = [$product->id => 1];

        foreach ([null, 'text', [$product->id => -5], [$product->id => 'many']] as $input) {
            $this->withSession(['carts' => $carts])
                ->post('/update-cart', ['num_product' => $input])
                ->assertSessionHasErrors()
                ->assertSessionHas('carts', $carts);
        }
    }

    public function test_removing_a_product_needs_a_post_request(): void
    {
        $product = Product::factory()->create();
        $this->withSession(['carts' => [$product->id => 1]]);

        $this->get("/carts/delete/{$product->id}")->assertStatus(405);
        $this->post("/carts/delete/{$product->id}")->assertRedirect('/carts')->assertSessionHas('carts', []);
    }

    public function test_checkout_saves_the_order_and_sends_a_confirmation(): void
    {
        Mail::fake();
        $product = Product::factory()->create(['price' => 650000, 'price_sale' => 520000]);

        // The note is optional.
        $this->withSession(['carts' => [$product->id => 2]])
            ->post('/carts', self::DETAILS + ['content' => ''])
            ->assertRedirect('/carts')
            ->assertSessionHas('success')
            ->assertSessionMissing('carts');

        $customer = Customer::sole();
        $this->assertSame('An Nguyen', $customer->name);
        $this->assertDatabaseHas('carts', [
            'customer_id' => $customer->id,
            'product_id' => $product->id,
            'pty' => 2,
            'price' => 520000,
        ]);
        Mail::assertSent(OrderPlaced::class, fn (OrderPlaced $mail) => $mail->hasTo('an@example.com'));
    }

    public function test_the_confirmation_lists_the_order(): void
    {
        $customer = Customer::factory()->create(['name' => 'An Nguyen']);
        $product = Product::factory()->create(['name' => 'Trench Coat']);
        Cart::create(['customer_id' => $customer->id, 'product_id' => $product->id, 'pty' => 2, 'price' => 100000]);

        (new OrderPlaced($customer))
            ->assertHasSubject("We received your order #{$customer->id}")
            ->assertSeeInHtml('Trench Coat')
            ->assertSeeInHtml('200.000');
    }

    public function test_checkout_with_missing_details_keeps_the_cart(): void
    {
        $product = Product::factory()->create();

        $this->withSession(['carts' => [$product->id => 1]])
            ->post('/carts', ['email' => 'not-an-email'])
            ->assertSessionHasErrors(['name', 'phone', 'address', 'email'])
            ->assertSessionHas('carts');

        $this->assertDatabaseCount('customers', 0);
    }

    public function test_an_empty_cart_cannot_be_ordered(): void
    {
        Queue::fake();
        $inactive = Product::factory()->create(['active' => 0]);

        $this->post('/carts', self::DETAILS)->assertSessionHas('error');
        $this->withSession(['carts' => [$inactive->id => 1]])->post('/carts', self::DETAILS)->assertSessionHas('error');

        $this->assertDatabaseCount('customers', 0);
        Queue::assertNotPushed(SendMail::class);
    }

    public function test_a_mail_failure_does_not_undo_the_order(): void
    {
        Mail::shouldReceive('to')->andThrow(new RuntimeException('Mail server is down'));
        $product = Product::factory()->create();

        $this->withSession(['carts' => [$product->id => 1]])
            ->post('/carts', self::DETAILS)
            ->assertSessionHas('success')
            ->assertSessionMissing('carts');

        $this->assertDatabaseCount('customers', 1);
        $this->assertDatabaseCount('carts', 1);
    }
}
