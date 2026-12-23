<?php

namespace App\Http\Services\Menu;

use App\Models\Menu;
use Illuminate\Support\Facades\Session;

class MenuService
{
    /**
     * Top-level categories an item can be placed under.
     */
    public function getParent(?int $exceptId = null)
    {
        return Menu::where('parent_id', 0)
            ->when($exceptId, fn ($query) => $query->whereKeyNot($exceptId))
            ->get();
    }

    public function show()
    {
        return Menu::select('id', 'name')
            ->where('parent_id', 0)
            ->where('active', 1)
            ->orderbyDesc('id')
            ->get();
    }

    /**
     * Every category: the list is drawn as a tree, so it cannot be split into pages.
     */
    public function getAll()
    {
        return Menu::orderbyDesc('id')->get();
    }

    /**
     * @param  array<string, mixed>  $data  Validated category fields
     */
    public function create(array $data): void
    {
        Menu::create($data);
        Session::flash('success', 'Category created');
    }

    /**
     * Delete a category together with its direct children.
     */
    public function destroy($request): bool
    {
        $menu = Menu::find((int) $request->input('id'));

        if ($menu === null) {
            return false;
        }

        return Menu::whereKey($menu->id)->orWhere('parent_id', $menu->id)->delete() > 0;
    }

    /**
     * @param  array<string, mixed>  $data  Validated category fields
     */
    public function update(array $data, Menu $menu): void
    {
        $menu->update($data);
        Session::flash('success', 'Category update successful');
    }

    public function getId($id)
    {
        return Menu::where('id', $id)->where('active', 1)->firstOrFail();
    }

    public function getProduct($menu, $request)
    {
        $query = $menu->products()->select('id', 'name', 'price', 'price_sale', 'thumb')
            ->where('active', 1);

        if (in_array($request->input('price'), ['asc', 'desc'], true)) {
            // Sort by what the customer pays, not by the crossed-out price.
            $query->orderByRaw('CASE WHEN price_sale > 0 THEN price_sale ELSE price END '.$request->input('price'));
        }

        return $query
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();
    }
}
