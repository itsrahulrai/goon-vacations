<?php

namespace App\Http\Middleware;

use App\Services\MenuService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ShareGlobalData
{
    public function __construct(protected MenuService $menus) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->is('admin*')) {
            View::share([
                'headerMenu' => $this->menus->tree('header'),
                'footerCompanyMenu' => $this->menus->tree('footer_company'),
                'footerDestinationMenu' => $this->menus->tree('footer_destination'),
            ]);
        }

        return $next($request);
    }
}
