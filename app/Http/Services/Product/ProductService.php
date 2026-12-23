<?php

namespace App\Http\Services\Product;

use App\Models\Menu;
use App\Models\Product;
use Illuminate\Support\Facades\Session;

class ProductService
{
    public function getMenu()
    {
        return Menu::orderBy('name')->get();
    }

    public function get()
    {
        return Product::with('menu')
            ->orderbyDesc('id')->paginate(15);
    }

    /**
     * @param  array<string, mixed>  $data  Validated product fields
     */
    public function insert(array $data): void
    {
        Product::create($data);
        Session::flash('success', 'Add product success');
    }

    public function delete($request): bool
    {
        return (bool) Product::find((int) $request->input('id'))?->delete();
    }

    /**
     * @param  array<string, mixed>  $data  Validated product fields
     */
    public function update(array $data, Product $product): void
    {
        $product->update($data);
        Session::flash('success', 'Update success');
    }
}
