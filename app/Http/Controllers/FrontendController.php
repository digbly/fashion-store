<?php

namespace App\Http\Controllers;

use Digbly\Core\Http\Controllers\Controller;
use Digbly\Core\Support\SidebarRenderer;
use Illuminate\Contracts\View\View;

abstract class FrontendController extends Controller
{
    /**
     * Render a public Blade view. The layout composer adds the shell data
     * (brand, menus, cart); only the sidebar widgets are resolved here.
     *
     * @param  array<string, mixed>  $data
     */
    protected function render(string $view, array $data = []): View
    {
        return view($view, array_merge([
            'sidebarWidgets' => app(SidebarRenderer::class)->payload('sidebar'),
        ], $data));
    }
}
