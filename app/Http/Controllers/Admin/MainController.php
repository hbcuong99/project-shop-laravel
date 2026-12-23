<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Menu;
use App\Models\Post;
use App\Models\Product;

class MainController extends Controller
{
    public function index()
    {
        return view('admin.home', [
            'title' => 'Dashboard',
            'stats' => [
                ['label' => 'Orders', 'count' => Customer::count(), 'url' => '/admin/customers', 'icon' => 'fa-cart-plus', 'color' => 'bg-info'],
                ['label' => 'Products', 'count' => Product::count(), 'url' => '/admin/products/list', 'icon' => 'fa-store', 'color' => 'bg-success'],
                ['label' => 'Categories', 'count' => Menu::count(), 'url' => '/admin/menus/list', 'icon' => 'fa-bars', 'color' => 'bg-warning'],
                ['label' => 'Posts', 'count' => Post::count(), 'url' => '/admin/posts/list', 'icon' => 'fa-newspaper', 'color' => 'bg-secondary'],
            ],
        ]);
    }
}
