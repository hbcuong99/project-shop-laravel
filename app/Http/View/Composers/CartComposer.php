<?php

namespace App\Http\View\Composers;

use App\Http\Services\CartService;
use Illuminate\View\View;

class CartComposer
{
    public function __construct(protected CartService $cartService) {}

    public function compose(View $view)
    {
        // Always set "products": the partial would otherwise inherit the page's own product list.
        $view->with('products', $this->cartService->getProduct());
        $view->with('carts', $this->cartService->items());
    }
}
