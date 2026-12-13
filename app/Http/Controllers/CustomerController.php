<?php

namespace App\Http\Controllers;

use App\Http\Requests\Customers\CustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $customers = Customer::query()
            ->withCount(['orders', 'addresses'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('name', 'ilike', "%{$q}%")
                        ->orWhere('email', 'ilike', "%{$q}%");
                });
            })
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('customers.index', compact('customers', 'q'));
    }

    public function create(): View
    {
        return view('customers.form', ['customer' => new Customer]);
    }

    public function store(CustomerRequest $request): RedirectResponse
    {
        Customer::query()->create($this->payload($request));

        return redirect()->route('customers.index')->with('noted', 'User created.');
    }

    public function show(Customer $customer): View
    {
        $customer->load(['addresses', 'orders' => fn ($query) => $query->latest('created_at')]);

        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer): View
    {
        return view('customers.form', compact('customer'));
    }

    public function update(CustomerRequest $request, Customer $customer): RedirectResponse
    {
        $customer->update($this->payload($request, $customer));

        return redirect()->route('customers.show', $customer)->with('noted', 'User updated.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return redirect()->route('customers.index')->with('noted', 'User deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(CustomerRequest $request, ?Customer $customer = null): array
    {
        $payload = [
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'phone' => $request->input('phone'),
        ];

        if ($request->filled('password')) {
            $payload['password_hash'] = Hash::make($request->string('password')->toString());
        }

        return $payload;
    }
}
