<?php

namespace App\Http\Controllers\Catalog;

use App\Models\GiftPerson;

class GiftPersonController extends TaxonomyController
{
    protected function modelClass(): string
    {
        return GiftPerson::class;
    }

    protected function routePrefix(): string
    {
        return 'gift-persons';
    }

    protected function heading(): string
    {
        return 'Gift persons';
    }

    protected function kicker(): string
    {
        return 'Catalog';
    }

    protected function extraFields(): array
    {
        return [
            ['name' => 'text', 'label' => 'Note', 'type' => 'textarea'],
            ['name' => 'image', 'label' => 'Image', 'type' => 'text'],
        ];
    }
}
