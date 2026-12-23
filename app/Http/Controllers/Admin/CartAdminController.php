<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\CartService;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartAdminController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        return view('admin.cart.customer', [
            'title' => 'Order List',
            'customers' => $this->cartService->getCustomer(),
        ]);
    }

    public function show(Customer $customer)
    {
        $carts = $this->cartService->getProductForCart($customer);

        return view('admin.cart.detail', [
            'title' => 'Order details'.' '.$customer->name,
            'customer' => $customer,
            'carts' => $carts,
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        if ($this->cartService->destroy($request)) {
            return response()->json([
                'error' => false,
                'message' => 'Successfully deleted the order',
            ]);
        }

        return response()->json(['error' => true]);
    }
}
