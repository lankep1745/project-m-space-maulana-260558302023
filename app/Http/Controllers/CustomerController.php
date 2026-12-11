<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $query = Customer::query()
            ->where('user_id', $request->user()->id)
            ->with(['invoices' => fn ($q) => $q->orderByDesc('id')]);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('whatsapp', 'like', "%{$search}%");
            });
        }

        $customers = $query->orderByDesc('total_spent')->get();

        $vipCount = $customers->filter(fn ($c) => (float) $c->total_spent >= 500000)->count();
        $repeatCount = $customers->filter(fn ($c) => (float) $c->total_spent < 500000 && (int) $c->total_orders >= 2)->count();

        return view('operations.customers.index', [
            'customers' => $customers,
            'vipCount' => $vipCount,
            'repeatCount' => $repeatCount,
            'search' => $search,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $cleanWa = $this->normalizeWhatsapp($validated['whatsapp']);

        $customer = Customer::create([
            'user_id' => $request->user()->id,
            'name' => $validated['name'],
            'whatsapp' => $cleanWa,
            'total_orders' => 0,
            'total_spent' => 0,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('operations.customers.index')
            ->with('status', 'CRM CONTACT ADDED // ' . $customer->name);
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        abort_if($customer->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $customer->update([
            'name' => $validated['name'],
            'whatsapp' => $this->normalizeWhatsapp($validated['whatsapp']),
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('operations.customers.index')
            ->with('status', 'CRM CONTACT UPDATED // ' . $customer->name);
    }

    public function destroy(Request $request, Customer $customer): RedirectResponse
    {
        abort_if($customer->user_id !== $request->user()->id, 403);

        $name = $customer->name;
        $customer->delete();

        return redirect()
            ->route('operations.customers.index')
            ->with('status', 'CRM CONTACT REMOVED // ' . $name);
    }

    private function normalizeWhatsapp(string $raw): string
    {
        $digits = preg_replace('/\D+/', '', $raw) ?: '';
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return $digits;
    }
}
