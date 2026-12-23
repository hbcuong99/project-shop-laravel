<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\CreateFormRequest;
use App\Http\Services\Product\ProductService;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index()
    {
        return view('admin.product.list', [
            'title' => 'Product list',
            'products' => $this->productService->get(),
        ]);
    }

    public function create()
    {
        return view('admin.product.add', [
            'title' => 'Add new product',
            'menus' => $this->productService->getMenu(),
        ]);
    }

    public function store(CreateFormRequest $request)
    {
        $this->productService->insert($request->validated());

        return redirect()->back();
    }

    public function show(Product $product)
    {
        return view('admin.product.edit', [
            'title' => 'Edit Product',
            'product' => $product,
            'menus' => $this->productService->getMenu(),
        ]);
    }

    public function update(CreateFormRequest $request, Product $product)
    {
        $this->productService->update($request->validated(), $product);

        return redirect('/admin/products/list');
    }

    public function destroy(Request $request): JsonResponse
    {
        if ($this->productService->delete($request)) {
            return response()->json([
                'error' => false,
                'message' => 'Successfully deleted the item',
            ]);
        }

        return response()->json(['error' => true]);
    }
}
