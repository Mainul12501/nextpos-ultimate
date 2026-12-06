<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * "Hide e-commerce pages" switch, managed only from the Warehouses page.
 * When on, the SPA hides the menus/pages listed in config/ecommerceHidden.js.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('crm_settings') && ! Schema::hasColumn('crm_settings', 'hide_ecommerce_pages')) {
            Schema::table('crm_settings', function (Blueprint $table) {
                $table->boolean('hide_ecommerce_pages')->default(false);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('crm_settings') && Schema::hasColumn('crm_settings', 'hide_ecommerce_pages')) {
            Schema::table('crm_settings', function (Blueprint $table) {
                $table->dropColumn('hide_ecommerce_pages');
            });
        }
    }
};
