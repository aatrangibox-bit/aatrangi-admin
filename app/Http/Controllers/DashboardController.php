<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\EmailTemplate;
use App\Models\Order;
use App\Models\Product;
use App\Models\StaticPage;
use App\Models\StoreSetting;
use App\Models\Vendor;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'counts' => [
                'finds' => Product::query()->count(),
                'keepers' => Vendor::query()->count(),
                'slips' => Order::query()->count(),
                'keys' => Customer::query()->count(),
                'letters' => ContactMessage::query()->count(),
                'notes' => StaticPage::query()->count(),
                'post' => EmailTemplate::query()->count(),
            ],
            'recentOrders' => Order::query()->latest('created_at')->limit(6)->get(),
            'recentLetters' => ContactMessage::query()->latest('created_at')->limit(5)->get(),
            'meta' => StoreSetting::meta(),
        ]);
    }
}
