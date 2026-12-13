<?php

namespace Database\Seeders;

use App\Models\EmailTemplate;
use App\Models\StaticPage;
use Illuminate\Database\Seeder;

class OfficeContentSeeder extends Seeder
{
    public function run(): void
    {
        $letters = [
            [
                'slug' => 'order-placed',
                'name' => 'Packing slip placed',
                'subject' => 'Your Aatrangi slip {{order_id}} is on the table',
                'body' => "Hi {{name}},\n\nThe house has your bag. Slip {{order_id}} totals {{total}}.\n\nStay weird.\nAatrangi",
            ],
            [
                'slug' => 'order-shipped',
                'name' => 'Packing slip left the house',
                'subject' => '{{order_id}} has left the packing table',
                'body' => "Hi {{name}},\n\n{{order_id}} is on its way. Track it on the house site.\n\nStay Aatrangi.",
            ],
            [
                'slug' => 'welcome',
                'name' => 'House key cut',
                'subject' => 'Your key to the house',
                'body' => "Hi {{name}},\n\nThe door knows you now. Come look around.\n\nStay weird. Stay Aatrangi.",
            ],
        ];

        foreach ($letters as $letter) {
            EmailTemplate::query()->updateOrCreate(
                ['slug' => $letter['slug']],
                $letter + ['is_active' => true]
            );
        }

        $notes = [
            [
                'slug' => 'faq',
                'title' => 'FAQs',
                'kicker' => 'House notes',
                'sort_order' => 1,
                'body' => "Is this a real shop?\nThis is a working house demo. Finds and reviews are sample data.\n\nWhen is shipping free?\nOn bag totals of ₹999 and above.\n\nRupees or Singapore dollars?\nThe till keeps rupees. Flip the purse to see Singapore dollars at ₹62 = S$1.",
            ],
            [
                'slug' => 'shipping',
                'title' => 'Shipping',
                'kicker' => 'House notes',
                'sort_order' => 2,
                'body' => "Standard: free at/above ₹999, else ₹79.\nExpress: always ₹149.\nThe house packs in rupees even when the purse shows S$.",
            ],
            [
                'slug' => 'returns',
                'title' => 'Returns',
                'kicker' => 'House notes',
                'sort_order' => 3,
                'body' => "This demo house does not process real returns. Write a letter if a find arrived wrong in a later real shop.",
            ],
        ];

        foreach ($notes as $note) {
            StaticPage::query()->updateOrCreate(
                ['slug' => $note['slug']],
                $note + ['is_published' => true]
            );
        }
    }
}
