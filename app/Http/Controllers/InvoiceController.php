<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $invoices = Invoice::query()
            ->where('user_id', $user->id)
            ->with('customer')
            ->orderByDesc('id')
            ->get();

        $customers = Customer::query()
            ->where('user_id', $user->id)
            ->orderBy('name')
            ->get();

        $products = Product::query()
            ->where('user_id', $user->id)
            ->orderBy('name')
            ->get();

        $paidTotal = (float) $invoices->where('status', 'paid')->sum('total_amount');
        $unpaidTotal = (float) $invoices->where('status', 'unpaid')->sum('total_amount');

        return view('operations.invoices.index', [
            'invoices' => $invoices,
            'customers' => $customers,
            'products' => $products,
            'paidTotal' => $paidTotal,
            'unpaidTotal' => $unpaidTotal,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'customer_mode' => ['required', Rule::in(['existing', 'new'])],
            'customer_id' => [
                'nullable',
                'required_if:customer_mode,existing',
                Rule::exists('customers', 'id')->where(fn ($q) => $q->where('user_id', $user->id)),
            ],
            'new_customer_name' => ['nullable', 'required_if:customer_mode,new', 'string', 'max:255'],
            'new_customer_whatsapp' => ['nullable', 'required_if:customer_mode,new', 'string', 'max:30'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['paid', 'unpaid'])],
            'items' => ['required', 'array', 'min:1'],
            'items.*.name' => ['required', 'string', 'max:255'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
        ]);

        $invoice = DB::transaction(function () use ($user, $validated): Invoice {
            $customerId = null;

            if ($validated['customer_mode'] === 'new') {
                $cleanWa = preg_replace('/\D+/', '', (string) $validated['new_customer_whatsapp']);
                if (str_starts_with($cleanWa, '0')) {
                    $cleanWa = '62' . substr($cleanWa, 1);
                }
                $customer = Customer::create([
                    'user_id' => $user->id,
                    'name' => $validated['new_customer_name'],
                    'whatsapp' => $cleanWa ?: '628000000000',
                    'total_orders' => 0,
                    'total_spent' => 0,
                    'notes' => 'Ditambahkan otomatis dari Invoice Generator.',
                ]);
                $customerId = $customer->id;
            } elseif (! empty($validated['customer_id'])) {
                $customerId = (int) $validated['customer_id'];
            }

            $items = collect($validated['items'])->map(function (array $row): array {
                $qty = (int) $row['qty'];
                $price = round((float) $row['price'], 2);

                return [
                    'name' => $row['name'],
                    'qty' => $qty,
                    'price' => $price,
                    'total' => round($qty * $price, 2),
                ];
            })->values()->all();

            $subtotal = round((float) collect($items)->sum('total'), 2);
            $discount = round(min($subtotal, (float) ($validated['discount'] ?? 0)), 2);
            $totalAmount = round(max(0, $subtotal - $discount), 2);

            $invoiceNumber = 'INV-MS-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            $invoice = Invoice::create([
                'user_id' => $user->id,
                'customer_id' => $customerId,
                'invoice_number' => $invoiceNumber,
                'items_json' => $items,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total_amount' => $totalAmount,
                'status' => $validated['status'],
            ]);

            if ($invoice->status === 'paid') {
                $this->recordPaidSettlement($user, $invoice);
            }

            return $invoice;
        });

        return redirect()
            ->route('operations.invoices.index')
            ->with('status', 'INVOICE GENERATED // ' . $invoice->invoice_number . ' (' . strtoupper($invoice->status) . ')');
    }

    public function updateStatus(Request $request, Invoice $invoice): RedirectResponse
    {
        $user = $request->user();
        abort_if($invoice->user_id !== $user->id, 403);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['paid', 'unpaid'])],
        ]);

        $newStatus = $validated['status'];
        $previousStatus = $invoice->status;

        DB::transaction(function () use ($user, $invoice, $newStatus, $previousStatus): void {
            $invoice->update(['status' => $newStatus]);

            if ($previousStatus !== 'paid' && $newStatus === 'paid') {
                $this->recordPaidSettlement($user, $invoice);
            }
        });

        return redirect()
            ->route('operations.invoices.index')
            ->with('status', 'INVOICE STATUS // ' . $invoice->invoice_number . ' → ' . strtoupper($newStatus));
    }

    public function downloadPdf(Request $request, Invoice $invoice): Response
    {
        abort_if($invoice->user_id !== $request->user()->id, 403);

        $invoice->load('customer', 'user');

        $pdf = Pdf::loadView('operations.invoices.pdf', [
            'invoice' => $invoice,
        ])->setPaper('a4', 'portrait');

        return $pdf->download($invoice->invoice_number . '.pdf');
    }

    public function destroy(Request $request, Invoice $invoice): RedirectResponse
    {
        abort_if($invoice->user_id !== $request->user()->id, 403);

        $number = $invoice->invoice_number;
        $invoice->delete();

        return redirect()
            ->route('operations.invoices.index')
            ->with('status', 'INVOICE DELETED // ' . $number);
    }

    /**
     * Record cashflow income and increment CRM customer metrics when an invoice is settled as PAID.
     */
    private function recordPaidSettlement(User $user, Invoice $invoice): void
    {
        Transaction::create([
            'user_id' => $user->id,
            'type' => 'income',
            'category' => 'Penjualan Produk',
            'amount' => $invoice->total_amount,
            'transaction_date' => now()->toDateString(),
            'description' => 'Pelunasan Invoice ' . $invoice->invoice_number,
        ]);

        if ($invoice->customer_id) {
            $customer = Customer::where('user_id', $user->id)->find($invoice->customer_id);
            if ($customer) {
                $customer->increment('total_orders');
                $customer->increment('total_spent', (float) $invoice->total_amount);
            }
        }
    }
}
