<?php

namespace App\Http\Controllers\Catalog;

use App\Models\Occasion;

class OccasionController extends TaxonomyController
{
    protected function modelClass(): string
    {
        return Occasion::class;
    }

    protected function routePrefix(): string
    {
        return 'occasions';
    }

    protected function heading(): string
    {
        return 'Occasions';
    }

    protected function kicker(): string
    {
        return 'Catalog';
    }

    protected function extraFields(): array
    {
        return [
            ['name' => 'image', 'label' => 'Image', 'type' => 'text'],
            ['name' => 'featured', 'label' => 'On the house front', 'type' => 'checkbox'],
        ];
    }
}
