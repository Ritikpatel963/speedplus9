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
        // 1. GST Tax Slabs (Exempt 0%, 5%, 12%, 18%, 28%)
        Schema::create('tax_slabs', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g. "GST 18%", "GST 5%", "Exempt"
            $table->decimal('rate', 5, 2)->default(0.00); // 18.00
            $table->decimal('cgst_rate', 5, 2)->default(0.00); // 9.00
            $table->decimal('sgst_rate', 5, 2)->default(0.00); // 9.00
            $table->decimal('igst_rate', 5, 2)->default(0.00); // 18.00
            $table->decimal('cess_rate', 5, 2)->default(0.00);
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Units of Measurement (PCS, BOX, KGS, MTR, NOS, etc.)
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g. "Pieces", "Kilogram"
            $table->string('symbol', 10); // e.g. "PCS", "KGS"
            $table->string('uqc_code', 10)->nullable(); // GST standard UQC (e.g. "PCS-PIECES", "KGS-KILOGRAMS")
            $table->boolean('allow_decimals')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Product Categories (Hierarchical with parent_id)
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['company_id', 'slug']);
        });

        // 4. Products & Services (Item Master)
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('tax_slab_id')->nullable()->constrained()->nullOnDelete();

            $table->string('name');
            $table->string('sku', 50)->nullable()->index(); // Stock Keeping Unit / Item Code
            $table->string('barcode', 50)->nullable()->index(); // Barcode for fast scanner POS
            $table->string('hsn_sac_code', 10)->nullable()->index(); // Harmonized System Nomenclature
            $table->enum('item_type', ['goods', 'service'])->default('goods');

            // Pricing
            $table->decimal('purchase_price', 15, 2)->default(0.00);
            $table->decimal('sales_price', 15, 2)->default(0.00);
            $table->decimal('mrp', 15, 2)->default(0.00);
            $table->boolean('is_tax_inclusive')->default(false);

            // Stock Control
            $table->boolean('track_inventory')->default(true);
            $table->decimal('min_stock_level', 15, 2)->default(0.00);
            $table->decimal('max_stock_level', 15, 2)->default(0.00);
            $table->decimal('opening_stock', 15, 2)->default(0.00);
            $table->decimal('opening_stock_rate', 15, 2)->default(0.00);

            // Batch & Serial Tracking (Optional modules)
            $table->boolean('has_batch')->default(false);
            $table->boolean('has_expiry')->default(false);
            $table->boolean('has_serial_number')->default(false);

            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['company_id', 'sku']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('units');
        Schema::dropIfExists('tax_slabs');
    }
};
