<?php

namespace Tests\Unit;

use App\Helpers\Helper;
use App\Models\Menu;
use Tests\TestCase;

class HelperTest extends TestCase
{
    public function test_price_shows_the_sale_price_next_to_the_original(): void
    {
        $this->assertSame('<del>650.000</del> 520.000', Helper::price(650000, 520000));
    }

    public function test_price_without_a_sale(): void
    {
        $this->assertSame('650.000', Helper::price(650000, 0));
    }

    public function test_products_without_a_price_ask_to_contact_the_shop(): void
    {
        $this->assertSame('Contact us', Helper::price(0, 0));
    }

    public function test_navigation_nests_children_and_escapes_names(): void
    {
        $parent = (new Menu)->forceFill(['id' => 1, 'parent_id' => 0, 'name' => '<script>alert(1)</script>']);
        $child = (new Menu)->forceFill(['id' => 2, 'parent_id' => 1, 'name' => 'Watches']);

        $html = Helper::menus(collect([$parent, $child]));

        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('<ul class="sub-menu">', $html);
        $this->assertStringContainsString('/category/2-watches.html', $html);
    }

    public function test_admin_rows_escape_names(): void
    {
        $menu = (new Menu)->forceFill(['id' => 1, 'parent_id' => 0, 'name' => '<img src=x>', 'active' => 1]);

        $this->assertStringNotContainsString('<img', Helper::menu(collect([$menu])));
        $this->assertStringNotContainsString('<img', Helper::post(collect([$menu])));
    }
}
