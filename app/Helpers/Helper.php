<?php

namespace App\Helpers;

use Illuminate\Support\Str;

/**
 * Small HTML builders used by the views. The returned markup is printed
 * unescaped, so every stored value must go through e() here.
 */
class Helper
{
    public static function menu($menus, $parent_id = 0, $char = ''): string
    {
        return self::rows($menus, 'menus', $parent_id, $char);
    }

    public static function post($posts, $parent_id = 0, $char = ''): string
    {
        return self::rows($posts, 'posts', $parent_id, $char);
    }

    /**
     * Admin table rows for a tree of categories or posts.
     */
    protected static function rows($items, string $section, $parent_id, string $char): string
    {
        $html = '';

        foreach ($items as $item) {
            if ($item->parent_id == $parent_id) {
                $html .= '
                <tr>
                    <td>'.$item->id.'</td>
                    <td>'.$char.e($item->name).'</td>
                    <td>'.self::active($item->active).'</td>
                    <td>'.$item->updated_at.'</td>
                    <td>
                        <a class="btn btn-primary btn-sm" href="/admin/'.$section.'/edit/'.$item->id.'">
                        <i class="fas fa-edit"></i>
                        </a>
                        <a href="#" class="btn btn-danger btn-sm"
                            onclick="removeRow('.$item->id.', \'/admin/'.$section.'/destroy\')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                ';

                $html .= self::rows($items, $section, $item->id, $char.'--');
            }
        }

        return $html;
    }

    public static function active($active = 0): string
    {
        return $active == 0 ? '<span class="btn btn-danger btn-xs">NO</span>'
                : '<span class="btn btn-success btn-xs">YES</span>';
    }

    /**
     * Nested list items for the storefront navigation.
     */
    public static function menus($menus, $parent_id = 0): string
    {
        $html = '';

        foreach ($menus as $menu) {
            if ($menu->parent_id == $parent_id) {
                $html .= '
                    <li>
                        <a href="/category/'.$menu->id.'-'.Str::slug($menu->name).'.html">
                            '.e($menu->name).'
                        </a>';

                if (self::isChild($menus, $menu->id)) {
                    $html .= '<ul class="sub-menu">';
                    $html .= self::menus($menus, $menu->id);
                    $html .= '</ul>';
                }

                $html .= '</li>
                ';
            }
        }

        return $html;
    }

    public static function isChild($menus, $id): bool
    {
        foreach ($menus as $menu) {
            if ($menu->parent_id == $id) {
                return true;
            }
        }

        return false;
    }

    public static function money(int $amount): string
    {
        return number_format($amount, 0, '', '.');
    }

    /**
     * Price label: the sale price next to the crossed-out original, or a
     * note when the product has no price.
     */
    public static function price($price = 0, $priceSale = 0): string
    {
        if ($price != 0 && $priceSale != 0) {
            return '<del>'.self::money($price).'</del> '.self::money($priceSale);
        }

        if ($price != 0 || $priceSale != 0) {
            return self::money($price ?: $priceSale);
        }

        return 'Contact us';
    }
}
