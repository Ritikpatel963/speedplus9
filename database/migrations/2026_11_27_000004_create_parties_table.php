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
        // Parties (Sundry Debtors / Customers & Sundry Creditors / Suppliers)
        Schema::create('parties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            
            // Party Classification
            $table->enum('party_type', ['customer', 'supplier', 'both'])->default('customer')->index();
            $table->string('name'); // Legal Name / Contact Person
            $table->string('trade_name')->nullable(); // Doing Business As
            
            // GST & Statutory
            $table->string('gstin', 15)->nullable()->index();
            $table->string('pan', 10)->nullable()->index();
            $table->enum('gst_reg_type', ['regular', 'composition', 'unregistered', 'consumer', 'overseas'])->default('unregistered');
            
            // Contact
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('mobile')->nullable()->index();
            
            // Billing Address
            $table->string('billing_address_line1')->nullable();
            $table->string('billing_address_line2')->nullable();
            $table->string('billing_city')->nullable();
            $table->string('billing_state')->default('Maharashtra');
            $table->string('billing_state_code', 2)->default('27');
            $table->string('billing_pincode', 6)->nullable();
            $table->string('billing_country')->default('India');

            // Shipping Address (in case of different delivery address)
            $table->boolean('same_as_billing')->default(true);
            $table->string('shipping_address_line1')->nullable();
            $table->string('shipping_address_line2')->nullable();
            $table->string('shipping_city')->nullable();
            $table->string('shipping_state')->nullable();
            $table->string('shipping_state_code', 2)->nullable();
            $table->string('shipping_pincode', 6)->nullable();

            // Financial & Credit Controls
            $table->decimal('opening_balance', 15, 2)->default(0.00);
            $table->enum('opening_balance_type', ['dr', 'cr'])->default('dr'); // dr = Receivable, cr = Payable
            $table->decimal('credit_limit', 15, 2)->default(0.00); // 0 = no limit
            $table->integer('credit_period_days')->default(0); // 0 = cash sale
            $table->decimal('current_balance', 15, 2)->default(0.00);

            // Bank Details
            $table->string('bank_name')->nullable();
            $table->string('bank_account_no')->nullable();
            $table->string('bank_ifsc', 11)->nullable();
            $table->string('upi_id')->nullable();

            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['company_id', 'party_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parties');
    }
};
