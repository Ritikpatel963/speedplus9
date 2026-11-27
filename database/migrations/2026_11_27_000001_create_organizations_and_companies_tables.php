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
        // 1. Organizations (Top-level SaaS account or enterprise group)
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('status')->default('active'); // active, suspended, trial
            $table->timestamps();
        });

        // 2. Companies (Legal business entities under an organization)
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->string('legal_name');
            $table->string('trade_name')->nullable();
            $table->string('gstin', 15)->nullable()->index();
            $table->string('pan', 10)->nullable()->index();
            $table->string('cin', 21)->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            
            // Address
            $table->string('address_line1')->nullable();
            $table->string('address_line2')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->default('Maharashtra');
            $table->string('state_code', 2)->default('27'); // Indian State Code (e.g., 27 for MH)
            $table->string('pincode', 6)->nullable();
            $table->string('country')->default('India');

            // Tax & Business profile
            $table->boolean('is_gst_registered')->default(true);
            $table->boolean('is_composition_scheme')->default(false);
            $table->string('currency', 3)->default('INR');
            $table->string('currency_symbol', 10)->default('₹');
            $table->string('logo_path')->nullable();
            $table->string('signature_path')->nullable();
            $table->json('invoice_settings')->nullable(); // terms, bank details, notes
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Branches (Locations, showrooms, offices per company)
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // e.g. "Main Showroom", "Warehouse Branch"
            $table->string('code', 20)->nullable(); // e.g. "BR-01"
            $table->string('gstin', 15)->nullable(); // In case branch has distinct GSTIN
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('state_code', 2)->nullable();
            $table->string('pincode', 6)->nullable();
            $table->boolean('is_head_office')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 4. Warehouses (Physical inventory storage locations)
        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('code', 20)->nullable();
            $table->string('address')->nullable();
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 5. Financial Years (e.g. 2026-27: 01-Apr-2026 to 31-Mar-2027)
        Schema::create('financial_years', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('name', 20); // e.g. "2026-27"
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_closed')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('financial_years');
        Schema::dropIfExists('warehouses');
        Schema::dropIfExists('branches');
        Schema::dropIfExists('companies');
        Schema::dropIfExists('organizations');
    }
};
