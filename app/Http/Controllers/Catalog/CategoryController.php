<?php

namespace App\Http\Controllers\Catalog;

use App\Models\Category;

class CategoryController extends TaxonomyController
{
    protected function modelClass(): string
    {
        return Category::class;
    }

    protected function routePrefix(): string
    {
        return 'categories';
    }

    protected function heading(): string
    {
        return 'Categories';
    }

    protected function kicker(): string
    {
        return 'Catalog';
    }

    protected function extraFields(): array
    {
        return [
            ['name' => 'emoji', 'label' => 'Emoji', 'type' => 'text'],
            ['name' => 'image', 'label' => 'Image', 'type' => 'text'],
            ['name' => 'blurb', 'label' => 'Blurb', 'type' => 'textarea'],
        ];
    }
}
