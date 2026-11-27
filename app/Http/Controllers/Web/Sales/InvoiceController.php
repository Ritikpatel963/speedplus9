<?php

namespace App\Http\Controllers\Web\Sales;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Party;
use App\Models\Product;
use App\Models\SalesInvoice;
use App\Models\SalesInvoiceItem;
use App\Models\TaxSlab;
use App\Services\DocumentNumberingService;
use App\Services\GstCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function __construct(
        protected GstCalculationService $gstService,
        protected DocumentNumberingService $numberingService
    ) {}

    public function index(Request $request)
    {
        $company = Company::first();
        $query = SalesInvoice::with(['party'])->where('company_id', $company->id ?? 1);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_gstin', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('invoice_type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('payment_status', $request->status);
        }

        $invoices = $query->orderBy('invoice_date', 'desc')->orderBy('id', 'desc')->paginate(15);

        $summary = [
            'total_sales' => SalesInvoice::where('company_id', $company->id ?? 1)->sum('grand_total'),
            'total_tax' => SalesInvoice::where('company_id', $company->id ?? 1)->sum(DB::raw('total_cgst_amount + total_sgst_amount + total_igst_amount')),
            'total_unpaid' => SalesInvoice::where('company_id', $company->id ?? 1)->sum('balance_amount'),
        ];

        return view('backend.sales.invoices.index', compact('invoices', 'summary', 'company'));
    }

    public function create()
    {
        $company = Company::first();
        $customers = Party::where('company_id', $company->id ?? 1)
            ->whereIn('party_type', ['customer', 'both'])
            ->where('is_active', true)
            ->get();

        $products = Product::with(['unit', 'taxSlab'])
            ->where('company_id', $company->id ?? 1)
            ->where('is_active', true)
            ->get();

        $taxSlabs = TaxSlab::where('is_active', true)->get();

        return view('backend.sales.invoices.create', compact('company', 'customers', 'products', 'taxSlabs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'invoice_date' => 'required|date',
            'customer_name' => 'required|string|max:255',
            'place_of_supply_code' => 'required|string|size:2',
            'items' => 'required|array|min:1',
            'items.*.item_name' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:0.001',
            'items.*.rate' => 'required|numeric|min:0',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
            'items.*.gst_rate' => 'required|numeric|min:0|max:100',
        ]);

        $company = Company::first();
        $companyStateCode = $company->state_code ?? '27';
        $placeOfSupplyCode = $request->place_of_supply_code;

        $calculatedItems = [];
        foreach ($request->items as $itemData) {
            $calc = $this->gstService->calculateItem(
                (float) $itemData['quantity'],
                (float) $itemData['rate'],
                (float) ($itemData['discount_percent'] ?? 0),
                (float) $itemData['gst_rate'],
                $companyStateCode,
                $placeOfSupplyCode
            );

            $calculatedItems[] = array_merge($itemData, $calc);
        }

        $totals = $this->gstService->calculateInvoiceTotals($calculatedItems);

        $invoiceType = $request->invoice_type ?? 'tax_invoice';
        $prefix = match ($invoiceType) {
            'bill_of_supply' => 'BOS',
            'commercial_bill' => 'COM',
            default => 'INV',
        };

        $invoiceNumber = $this->numberingService->getNextNumber(
            $company->id ?? 1,
            $invoiceType,
            $prefix,
            '2026-27',
            $company->branches()->first()->id ?? null
        );

        $paidAmount = (float) ($request->paid_amount ?? $totals['grand_total']);
        $balanceAmount = max(0, round($totals['grand_total'] - $paidAmount, 2));
        $paymentStatus = $balanceAmount <= 0 ? 'paid' : ($paidAmount > 0 ? 'partial' : 'unpaid');

        $invoice = DB::transaction(function () use (
            $company, $request, $invoiceNumber, $invoiceType, $placeOfSupplyCode,
            $calculatedItems, $totals, $paidAmount, $balanceAmount, $paymentStatus
        ) {
            $inv = SalesInvoice::create([
                'company_id' => $company->id ?? 1,
                'branch_id' => $company->branches()->first()->id ?? 1,
                'financial_year_id' => $company->financialYears()->first()->id ?? null,
                'party_id' => $request->party_id ?: null,
                'invoice_number' => $invoiceNumber,
                'invoice_date' => $request->invoice_date,
                'due_date' => $request->due_date,
                'invoice_type' => $invoiceType,
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'customer_gstin' => $request->customer_gstin,
                'place_of_supply_state' => $request->place_of_supply_state ?? 'Maharashtra',
                'place_of_supply_code' => $placeOfSupplyCode,
                'is_inter_state' => ($company->state_code ?? '27') !== $placeOfSupplyCode,
                'billing_address' => $request->billing_address,
                'shipping_address' => $request->shipping_address,
                'total_taxable_amount' => $totals['total_taxable_amount'],
                'total_cgst_amount' => $totals['total_cgst_amount'],
                'total_sgst_amount' => $totals['total_sgst_amount'],
                'total_igst_amount' => $totals['total_igst_amount'],
                'total_cess_amount' => 0.00,
                'total_discount_amount' => $totals['total_discount_amount'],
                'round_off' => $totals['round_off'],
                'grand_total' => $totals['grand_total'],
                'payment_mode' => $request->payment_mode ?? 'cash',
                'paid_amount' => $paidAmount,
                'balance_amount' => $balanceAmount,
                'payment_status' => $paymentStatus,
                'status' => 'finalized',
                'notes' => $request->notes,
                'created_by' => auth()->id() ?? 1,
            ]);

            foreach ($calculatedItems as $item) {
                SalesInvoiceItem::create([
                    'sales_invoice_id' => $inv->id,
                    'product_id' => $item['product_id'] ?? null,
                    'item_name' => $item['item_name'],
                    'hsn_sac_code' => $item['hsn_sac_code'] ?? null,
                    'unit_symbol' => $item['unit_symbol'] ?? 'PCS',
                    'quantity' => $item['quantity'],
                    'rate' => $item['rate'],
                    'discount_percent' => $item['discount_percent'] ?? 0,
                    'discount_amount' => $item['discount_amount'],
                    'taxable_amount' => $item['taxable_amount'],
                    'gst_rate' => $item['gst_rate'],
                    'cgst_rate' => $item['cgst_rate'],
                    'cgst_amount' => $item['cgst_amount'],
                    'sgst_rate' => $item['sgst_rate'],
                    'sgst_amount' => $item['sgst_amount'],
                    'igst_rate' => $item['igst_rate'],
                    'igst_amount' => $item['igst_amount'],
                    'total_amount' => $item['total_amount'],
                ]);
            }

            if ($request->party_id && $balanceAmount > 0) {
                Party::where('id', $request->party_id)->increment('current_balance', $balanceAmount);
            }

            return $inv;
        });

        return redirect()->route('admin.sales.invoices.show', $invoice->id)
            ->with('success', "Invoice {$invoice->invoice_number} generated successfully!");
    }

    public function show($id)
    {
        $invoice = SalesInvoice::with(['company', 'branch', 'party', 'items'])->findOrFail($id);
        return view('backend.sales.invoices.show', compact('invoice'));
    }

    public function print($id)
    {
        $invoice = SalesInvoice::with(['company', 'branch', 'party', 'items'])->findOrFail($id);
        return view('backend.print.invoices.gst_invoice', compact('invoice'));
    }
}
