<?php

namespace App\Http\Controllers;

use App\Http\Services\Menu\MenuService;
use App\Http\Services\Product\ProductHomeService;
use App\Http\Services\Slider\SliderService;
use Illuminate\Http\Request;

class ShopMainController extends Controller
{
    protected $slider;

    protected $menu;

    protected $product;

    public function __construct(MenuService $menu, SliderService $slider, ProductHomeService $product)
    {
        $this->menu = $menu;
        $this->slider = $slider;
        $this->product = $product;
    }

    public function index()
    {
        return view('home', [
            'title' => config('app.name'),
            'menus' => $this->menu->show(),
            'sliders' => $this->slider->show(),
            'products' => $this->product->get(),
        ]);
    }

    public function loadProduct(Request $request)
    {
        $page = (int) $request->validate(['page' => 'required|integer|min:0|max:100000'])['page'];
        $result = $this->product->get($page);
        if (count($result) != 0) {
            $html = view('products.list', ['products' => $result])->render();

            return response()->json(['html' => $html]);
        }

        return response()->json(['html' => '']);
    }
}
