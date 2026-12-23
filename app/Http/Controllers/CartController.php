<?php

namespace App\Http\Controllers;

use App\Http\Requests\Cart\CheckoutRequest;
use App\Http\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index(Request $request)
    {
        if ($this->cartService->create($request) === false) {
            return redirect()->back();
        }

        return redirect('/carts');
    }

    public function show()
    {
        return view('carts.list', [
            'title' => 'Cart',
            'products' => $this->cartService->getProduct(),
            'carts' => $this->cartService->items(),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'num_product' => 'required|array',
            'num_product.*' => 'required|integer|min:0|max:'.CartService::MAX_QUANTITY,
        ]);

        $this->cartService->update($validated['num_product']);

        return redirect('/carts');
    }

    public function remove(int $id)
    {
        $this->cartService->remove($id);

        return redirect('/carts');
    }

    public function addCart(CheckoutRequest $request)
    {
        $this->cartService->addCart($request->validated());

        return redirect('/carts');
    }
}
