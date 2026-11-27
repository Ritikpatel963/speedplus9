<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with foundation data.
     */
    public function run(): void
    {
        // 1. Standard Indian GST Tax Slabs
        $taxSlabs = [
            ['name' => 'GST 0% (Exempt)', 'rate' => 0.00, 'cgst_rate' => 0.00, 'sgst_rate' => 0.00, 'igst_rate' => 0.00, 'is_default' => false],
            ['name' => 'GST 5%', 'rate' => 5.00, 'cgst_rate' => 2.50, 'sgst_rate' => 2.50, 'igst_rate' => 5.00, 'is_default' => false],
            ['name' => 'GST 12%', 'rate' => 12.00, 'cgst_rate' => 6.00, 'sgst_rate' => 6.00, 'igst_rate' => 12.00, 'is_default' => false],
            ['name' => 'GST 18%', 'rate' => 18.00, 'cgst_rate' => 9.00, 'sgst_rate' => 9.00, 'igst_rate' => 18.00, 'is_default' => true],
            ['name' => 'GST 28%', 'rate' => 28.00, 'cgst_rate' => 14.00, 'sgst_rate' => 14.00, 'igst_rate' => 28.00, 'is_default' => false],
        ];
        foreach ($taxSlabs as $slab) {
            DB::table('tax_slabs')->insert(array_merge($slab, ['created_at' => now(), 'updated_at' => now()]));
        }

        // 2. Units of Measurement
        $units = [
            ['name' => 'Pieces', 'symbol' => 'PCS', 'uqc_code' => 'PCS-PIECES', 'allow_decimals' => false],
            ['name' => 'Boxes', 'symbol' => 'BOX', 'uqc_code' => 'BOX-BOX', 'allow_decimals' => false],
            ['name' => 'Meters', 'symbol' => 'MTR', 'uqc_code' => 'MTR-METERS', 'allow_decimals' => true],
            ['name' => 'Kilograms', 'symbol' => 'KGS', 'uqc_code' => 'KGS-KILOGRAMS', 'allow_decimals' => true],
            ['name' => 'Numbers', 'symbol' => 'NOS', 'uqc_code' => 'NOS-NUMBERS', 'allow_decimals' => false],
            ['name' => 'Rolls', 'symbol' => 'ROL', 'uqc_code' => 'ROL-ROLLS', 'allow_decimals' => false],
        ];
        foreach ($units as $u) {
            DB::table('units')->insert(array_merge($u, ['created_at' => now(), 'updated_at' => now()]));
        }

        // 3. Organization & Company
        $orgId = DB::table('organizations')->insertGetId([
            'name' => 'Anjali Business Group',
            'slug' => 'anjali-group',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $companyId = DB::table('companies')->insertGetId([
            'organization_id' => $orgId,
            'legal_name' => 'Anjali Enterprises Pvt Ltd',
            'trade_name' => 'Anjali Industrial Supplies',
            'gstin' => '27ABCDE1234F1Z5',
            'pan' => 'ABCDE1234F',
            'email' => 'admin@anjalienterprises.com',
            'phone' => '+91 20 2589 4400',
            'address_line1' => 'Plot No. 42, Industrial Area, Phase II',
            'address_line2' => 'Near City Tower',
            'city' => 'Pune',
            'state' => 'Maharashtra',
            'state_code' => '27',
            'pincode' => '411014',
            'country' => 'India',
            'is_gst_registered' => true,
            'is_composition_scheme' => false,
            'currency' => 'INR',
            'currency_symbol' => '₹',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $branchId = DB::table('branches')->insertGetId([
            'company_id' => $companyId,
            'name' => 'Main Showroom & Office',
            'code' => 'HQ-01',
            'city' => 'Pune',
            'state' => 'Maharashtra',
            'state_code' => '27',
            'is_head_office' => true,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $warehouseId = DB::table('warehouses')->insertGetId([
            'branch_id' => $branchId,
            'name' => 'Central Warehouse',
            'code' => 'WH-01',
            'is_default' => true,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('financial_years')->insert([
            'company_id' => $companyId,
            'name' => '2026-27',
            'start_date' => '2026-04-01',
            'end_date' => '2027-03-31',
            'is_active' => true,
            'is_closed' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Roles
        $roles = [
            ['name' => 'Super Administrator', 'slug' => 'super-admin', 'is_system' => true],
            ['name' => 'Business Owner', 'slug' => 'owner', 'is_system' => true],
            ['name' => 'Accountant', 'slug' => 'accountant', 'is_system' => false],
            ['name' => 'Sales Operator / Cashier', 'slug' => 'cashier', 'is_system' => false],
            ['name' => 'Inventory Manager', 'slug' => 'inventory-manager', 'is_system' => false],
        ];
        $roleIds = [];
        foreach ($roles as $r) {
            $roleIds[$r['slug']] = DB::table('roles')->insertGetId(array_merge($r, [
                'company_id' => $companyId,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // 5. Default Admin User
        $adminUserId = DB::table('users')->insertGetId([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'role_id' => $roleIds['super-admin'],
            'name' => 'Ritik Kumar',
            'email' => 'admin@anjalienterprises.com',
            'phone' => '+91 9876543210',
            'password' => Hash::make('password123'),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('user_branch_access')->insert([
            'user_id' => $adminUserId,
            'branch_id' => $branchId,
        ]);

        // 6. Categories
        $catElectrical = DB::table('categories')->insertGetId([
            'company_id' => $companyId,
            'name' => 'Electrical & Lighting',
            'slug' => 'electrical-lighting',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $catHardware = DB::table('categories')->insertGetId([
            'company_id' => $companyId,
            'name' => 'Hardware & Tools',
            'slug' => 'hardware-tools',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 7. Products
        $gst18Id = DB::table('tax_slabs')->where('rate', 18.00)->value('id');
        $gst12Id = DB::table('tax_slabs')->where('rate', 12.00)->value('id');
        $pcsUnitId = DB::table('units')->where('symbol', 'PCS')->value('id');
        $rolUnitId = DB::table('units')->where('symbol', 'ROL')->value('id');

        $products = [
            [
                'name' => '1.5mm Copper Wire 90m Roll',
                'sku' => 'ELC-CBL-015',
                'barcode' => '8901234567890',
                'hsn_sac_code' => '8544',
                'category_id' => $catElectrical,
                'unit_id' => $rolUnitId,
                'tax_slab_id' => $gst18Id,
                'purchase_price' => 1250.00,
                'sales_price' => 1650.00,
                'mrp' => 1950.00,
                'min_stock_level' => 20,
                'opening_stock' => 50,
            ],
            [
                'name' => 'LED Ceiling Downlight 12W White',
                'sku' => 'LGT-DL-12W',
                'barcode' => '8901234567891',
                'hsn_sac_code' => '9405',
                'category_id' => $catElectrical,
                'unit_id' => $pcsUnitId,
                'tax_slab_id' => $gst12Id,
                'purchase_price' => 220.00,
                'sales_price' => 380.00,
                'mrp' => 450.00,
                'min_stock_level' => 30,
                'opening_stock' => 120,
            ],
            [
                'name' => 'Modular Switch 6A 1-Way White',
                'sku' => 'SWT-6A-WH',
                'barcode' => '8901234567892',
                'hsn_sac_code' => '8536',
                'category_id' => $catElectrical,
                'unit_id' => $pcsUnitId,
                'tax_slab_id' => $gst18Id,
                'purchase_price' => 28.00,
                'sales_price' => 55.00,
                'mrp' => 65.00,
                'min_stock_level' => 100,
                'opening_stock' => 500,
            ],
        ];

        foreach ($products as $p) {
            DB::table('products')->insert(array_merge($p, [
                'company_id' => $companyId,
                'track_inventory' => true,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // 8. Parties (Customers & Suppliers)
        $parties = [
            [
                'party_type' => 'customer',
                'name' => 'Shree Krishna Enterprises',
                'trade_name' => 'Krishna Electricals',
                'gstin' => '27AABCU9603R1ZM',
                'pan' => 'AABCU9603R',
                'gst_reg_type' => 'regular',
                'mobile' => '+91 9822012345',
                'billing_city' => 'Pune',
                'billing_state' => 'Maharashtra',
                'billing_state_code' => '27',
                'credit_limit' => 200000.00,
                'credit_period_days' => 30,
            ],
            [
                'party_type' => 'customer',
                'name' => 'Ramesh Kumar (Retail Customer)',
                'trade_name' => null,
                'gstin' => null,
                'pan' => null,
                'gst_reg_type' => 'consumer',
                'mobile' => '+91 9422098765',
                'billing_city' => 'Pune',
                'billing_state' => 'Maharashtra',
                'billing_state_code' => '27',
                'credit_limit' => 0.00,
                'credit_period_days' => 0,
            ],
            [
                'party_type' => 'supplier',
                'name' => 'Polycab Wires & Cables Ltd',
                'trade_name' => 'Polycab India',
                'gstin' => '27AAACP1234A1ZP',
                'pan' => 'AAACP1234A',
                'gst_reg_type' => 'regular',
                'mobile' => '+91 22 6735 1400',
                'billing_city' => 'Mumbai',
                'billing_state' => 'Maharashtra',
                'billing_state_code' => '27',
                'credit_limit' => 1000000.00,
                'credit_period_days' => 45,
            ],
        ];

        foreach ($parties as $party) {
            DB::table('parties')->insert(array_merge($party, [
                'company_id' => $companyId,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
