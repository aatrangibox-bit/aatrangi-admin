<?php

namespace App\Http\Controllers\Catalog;

use App\Models\PriceBand;

class PriceBandController extends TaxonomyController
{
    protected function modelClass(): string
    {
        return PriceBand::class;
    }

    protected function routePrefix(): string
    {
        return 'price-bands';
    }

    protected function heading(): string
    {
        return 'Price bands';
    }

    protected function kicker(): string
    {
        return 'Catalog';
    }

    protected function extraFields(): array
    {
        return [
            ['name' => 'min_price', 'label' => 'Min ₹', 'type' => 'number'],
            ['name' => 'max_price', 'label' => 'Max ₹', 'type' => 'number'],
        ];
    }
}
