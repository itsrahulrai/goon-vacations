<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $customers = User::query()
            ->withCount('bookings')
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($x) => $x->where('name', 'like', $term)->orWhere('email', 'like', $term)->orWhere('phone', 'like', $term));
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(int $id): View
    {
        $customer = User::with(['bookings.bookable', 'wishlists.wishable'])->findOrFail($id);

        return view('admin.customers.show', compact('customer'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $customer = User::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($customer->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'status' => ['nullable', 'boolean'],
        ]);

        $data['status'] = $request->boolean('status');
        $customer->update($data);

        return back()->with('success', 'Customer updated.');
    }

    public function destroy(int $id): RedirectResponse
    {
        User::findOrFail($id)->delete();

        return back()->with('success', 'Customer deleted.');
    }
}
