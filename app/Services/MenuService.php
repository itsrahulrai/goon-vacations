<?php

namespace App\Services;

use App\Models\Menu;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class MenuService
{
    public const CACHE_PREFIX = 'menu_tree_';

    public function tree(string $position = 'header'): Collection
    {
        return Cache::rememberForever(self::CACHE_PREFIX.$position, function () use ($position) {
            return Menu::with('children.children')
                ->where('position', $position)
                ->active()
                ->roots()
                ->ordered()
                ->get();
        });
    }

    public static function flush(): void
    {
        foreach (['header', 'footer_company', 'footer_destination'] as $p) {
            Cache::forget(self::CACHE_PREFIX.$p);
        }
    }
}
