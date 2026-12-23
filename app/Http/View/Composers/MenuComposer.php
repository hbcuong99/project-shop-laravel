<?php

namespace App\Http\View\Composers;

use App\Http\Services\CartService;
use App\Models\Menu;
use Illuminate\View\View;

class MenuComposer
{
    public function __construct(protected CartService $cartService) {}

    public function compose(View $view)
    {
        $menus = Menu::select('id', 'name', 'parent_id')->where('active', 1)->orderByDesc('id')->get();

        $view->with('menus', $menus);
        $view->with('cartCount', count($this->cartService->items()));
    }
}
