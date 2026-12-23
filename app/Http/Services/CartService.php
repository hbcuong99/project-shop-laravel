<?php

namespace App\Http\Services;

use App\Jobs\SendMail;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Throwable;

/**
 * The cart lives in the session as [product id => quantity]. It is only
 * written to the database, as a customer with cart lines, at checkout.
 */
class CartService
{
    public const MAX_QUANTITY = 999;

    /**
     * @return array<int, int>
     */
    public function items(): array
    {
        return Session::get('carts') ?? [];
    }

    public function create($request): bool
    {
        $quantity = (int) $request->input('num-product');
        $product = Product::where('active', 1)->find((int) $request->input('product_id'));

        if ($quantity <= 0 || ! $product?->isPurchasable()) {
            Session::flash('error', 'Incorrect quantity or product');

            return false;
        }

        $carts = $this->items();
        $carts[$product->id] = min(($carts[$product->id] ?? 0) + $quantity, self::MAX_QUANTITY);
        Session::put('carts', $carts);

        return true;
    }

    /**
     * Products in the cart that can still be bought.
     *
     * @return Collection<int, Product>
     */
    public function getProduct(): Collection
    {
        return Product::select('id', 'name', 'price', 'price_sale', 'thumb')
            ->where('active', 1)
            ->whereIn('id', array_keys($this->items()))
            ->get()
            ->filter->isPurchasable()
            ->values();
    }

    /**
     * Change the quantity of products already in the cart; zero removes them.
     *
     * @param  array<int, int|string>  $quantities
     */
    public function update(array $quantities): void
    {
        $carts = $this->items();

        foreach (array_intersect_key($quantities, $carts) as $productId => $quantity) {
            $carts[$productId] = min((int) $quantity, self::MAX_QUANTITY);
        }

        Session::put('carts', array_filter($carts, fn (int $quantity) => $quantity > 0));
    }

    public function remove(int $productId): void
    {
        Session::put('carts', array_diff_key($this->items(), [$productId => true]));
    }

    /**
     * Turn the session cart into an order.
     *
     * @param  array<string, string|null>  $details  Validated customer details
     */
    public function addCart(array $details): bool
    {
        $products = $this->getProduct();

        if ($products->isEmpty()) {
            Session::flash('error', 'Your cart is empty');

            return false;
        }

        try {
            $customer = DB::transaction(function () use ($details, $products) {
                $customer = Customer::create(['content' => $details['content'] ?? ''] + $details);
                $this->infoProductCart($products, $customer->id);

                return $customer;
            });
        } catch (Throwable $err) {
            report($err);
            Session::flash('error', 'The order could not be placed, please try again later');

            return false;
        }

        Session::forget('carts');
        Session::flash('success', 'Your order has been placed');

        // The order is already saved: a mail problem must not look like a failed order.
        try {
            SendMail::dispatch($customer);
        } catch (Throwable $err) {
            report($err);
        }

        return true;
    }

    /**
     * @param  Collection<int, Product>  $products
     */
    protected function infoProductCart(Collection $products, int $customerId): bool
    {
        $carts = $this->items();

        return Cart::insert($products->map(fn (Product $product) => [
            'customer_id' => $customerId,
            'product_id' => $product->id,
            'pty' => $carts[$product->id],
            'price' => $product->finalPrice(),
        ])->all());
    }

    public function getCustomer()
    {
        return Customer::orderByDesc('id')->paginate(15);
    }

    public function getProductForCart($customer)
    {
        return $customer->carts()->with(['product' => function ($query) {
            $query->select('id', 'name', 'thumb');
        }])->get();
    }

    public function destroy($request): bool
    {
        // Order lines are removed by the foreign key cascade.
        return (bool) Customer::find((int) $request->input('id'))?->delete();
    }
}
