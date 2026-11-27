<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Document Sequences (For unbroken sequential invoice numbering per Indian GST rules)
        Schema::create('document_sequences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->string('document_type', 50); // tax_invoice, bill_of_supply, commercial_bill, pos_bill, quotation, credit_note
            $table->string('prefix', 20)->default('INV');
            $table->integer('current_number')->default(0);
            $table->string('fiscal_year', 10)->default('2026-27');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['company_id', 'document_type', 'prefix', 'fiscal_year']);
        });

        // 2. Sales Invoices
        Schema::create('sales_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('financial_year_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('party_id')->nullable()->constrained()->nullOnDelete(); // Nullable for counter cash sales

            // Document Details
            $table->string('invoice_number', 50)->index();
            $table->date('invoice_date');
            $table->date('due_date')->nullable();
            $table->enum('invoice_type', ['tax_invoice', 'bill_of_supply', 'commercial_bill'])->default('tax_invoice');

            // Customer Snapshot (Preserved historically at time of billing)
            $table->string('customer_name');
            $table->string('customer_phone')->nullable();
            $table->string('customer_gstin', 15)->nullable()->index();
            $table->string('place_of_supply_state', 50)->default('Maharashtra');
            $table->string('place_of_supply_code', 2)->default('27');
            $table->boolean('is_inter_state')->default(false); // true if supply code != company state code (IGST applies)
            $table->text('billing_address')->nullable();
            $table->text('shipping_address')->nullable();

            // Financial Totals
            $table->decimal('total_taxable_amount', 15, 2)->default(0.00);
            $table->decimal('total_cgst_amount', 15, 2)->default(0.00);
            $table->decimal('total_sgst_amount', 15, 2)->default(0.00);
            $table->decimal('total_igst_amount', 15, 2)->default(0.00);
            $table->decimal('total_cess_amount', 15, 2)->default(0.00);
            $table->decimal('total_discount_amount', 15, 2)->default(0.00);
            $table->decimal('round_off', 5, 2)->default(0.00);
            $table->decimal('grand_total', 15, 2)->default(0.00);

            // Payment tracking
            $table->enum('payment_mode', ['cash', 'upi', 'bank_transfer', 'cheque', 'credit', 'mixed'])->default('cash');
            $table->decimal('paid_amount', 15, 2)->default(0.00);
            $table->decimal('balance_amount', 15, 2)->default(0.00);
            $table->enum('payment_status', ['paid', 'partial', 'unpaid'])->default('paid');

            // Audit & Status
            $table->enum('status', ['draft', 'finalized', 'cancelled'])->default('finalized');
            $table->text('terms_and_conditions')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['company_id', 'invoice_number']);
            $table->index(['company_id', 'invoice_date']);
        });

        // 3. Sales Invoice Items (Line items)
        Schema::create('sales_invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_invoice_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            
            $table->string('item_name');
            $table->string('hsn_sac_code', 10)->nullable();
            $table->string('unit_symbol', 10)->default('PCS');
            
            // Quantity & Rate
            $table->decimal('quantity', 15, 3)->default(1.000);
            $table->decimal('rate', 15, 2)->default(0.00);
            $table->decimal('discount_percent', 5, 2)->default(0.00);
            $table->decimal('discount_amount', 15, 2)->default(0.00);
            $table->decimal('taxable_amount', 15, 2)->default(0.00);

            // Tax Details
            $table->decimal('gst_rate', 5, 2)->default(0.00);
            $table->decimal('cgst_rate', 5, 2)->default(0.00);
            $table->decimal('cgst_amount', 15, 2)->default(0.00);
            $table->decimal('sgst_rate', 5, 2)->default(0.00);
            $table->decimal('sgst_amount', 15, 2)->default(0.00);
            $table->decimal('igst_rate', 5, 2)->default(0.00);
            $table->decimal('igst_amount', 15, 2)->default(0.00);
            $table->decimal('cess_rate', 5, 2)->default(0.00);
            $table->decimal('cess_amount', 15, 2)->default(0.00);

            $table->decimal('total_amount', 15, 2)->default(0.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_invoice_items');
        Schema::dropIfExists('sales_invoices');
        Schema::dropIfExists('document_sequences');
    }
};
