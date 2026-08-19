<?php

namespace App\Http\Controllers\Admin;

use App\Models\Menu;
use App\Services\MenuService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class MenuController extends BaseCrudController
{
    protected string $model = Menu::class;
    protected string $routeName = 'admin.menus';
    protected string $title = 'Navigation Menus';
    protected string $singular = 'Menu Item';
    protected array $with = ['parent'];

    protected function searchColumn(): string
    {
        return 'title';
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:150', 'col' => 6, 'list' => true],
            ['name' => 'position', 'label' => 'Position', 'type' => 'select', 'rules' => 'required|in:header,footer_company,footer_destination', 'col' => 6, 'list' => true,
                'options' => ['header' => 'Header', 'footer_company' => 'Footer - Company', 'footer_destination' => 'Footer - Destinations']],
            ['name' => 'parent_id', 'label' => 'Parent', 'type' => 'select', 'rules' => 'nullable|exists:menus,id', 'col' => 6, 'list' => true,
                'options' => Menu::whereNull('parent_id')->ordered()->pluck('title', 'id')->toArray(), 'relation' => 'parent', 'relation_label' => 'title', 'placeholder' => '— Top level —'],
            ['name' => 'type', 'label' => 'Link Type', 'type' => 'select', 'rules' => 'required|in:custom,route,destination,package,cruise,service,page', 'col' => 6,
                'options' => ['custom' => 'Custom URL', 'route' => 'Named Route', 'destination' => 'Destination', 'package' => 'Package', 'cruise' => 'Cruise', 'service' => 'Service', 'page' => 'Page']],
            ['name' => 'url', 'label' => 'URL / Path', 'type' => 'text', 'rules' => 'nullable|string|max:255', 'col' => 6, 'hint' => 'e.g. /packages/thailand or https://...'],
            ['name' => 'route', 'label' => 'Route Name', 'type' => 'text', 'rules' => 'nullable|string|max:150', 'col' => 6, 'hint' => 'e.g. home, packages.index'],
            ['name' => 'target', 'label' => 'Target', 'type' => 'select', 'rules' => 'nullable|in:_self,_blank', 'col' => 4, 'options' => ['_self' => 'Same Tab', '_blank' => 'New Tab']],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'col' => 4, 'list' => true],
            ['name' => 'status', 'label' => 'Active', 'type' => 'checkbox', 'rules' => 'nullable|boolean', 'col' => 4, 'list' => true],
        ];
    }

    protected function afterSave(Model $item, Request $request): void
    {
        MenuService::flush();
    }

    public function destroy(int $id): \Illuminate\Http\RedirectResponse
    {
        $response = parent::destroy($id);
        MenuService::flush();

        return $response;
    }
}
