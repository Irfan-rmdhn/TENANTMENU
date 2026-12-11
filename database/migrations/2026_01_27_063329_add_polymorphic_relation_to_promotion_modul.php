<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('promotion_menu', function (Blueprint $table) {
            if (Schema::hasColumns('promotion_menu', ['tenant_id', 'tenant_menu_id'])) {
                $table->dropForeign(['tenant_id']);
                $table->dropForeign(['tenant_menu_id']);

                $table->dropColumn(['tenant_id', 'tenant_menu_id']);
            }

            if (! Schema::hasColumns('promotion_menu', ['promoable_type', 'promoable_id'])) {
                $table->after('promotion_id', function ($tbl) {
                    $tbl->morphs('promoable');
                    $tbl->index(['promoable_type', 'promoable_id'], 'promotion_polymorph_index');
                });
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Schema::table('promotion_menu', function (Blueprint $table) {
            if (Schema::hasColumns('promotion_menu', ['promoable_type', 'promoable_id'])) {
                $table->dropIndex('promotion_polymorph_index');
                $table->dropMorphs('promoable');
            }
    
            if (!Schema::hasColumn('promotion_menu', 'tenant_id')) {
                $table->foreignId('tenant_id')->constrained()->cascadeOnDelete()->after('promotion_id');
            }
            
            if (!Schema::hasColumn('promotion_menu', 'tenant_menu_id')) {
                $table->foreignId('tenant_menu_id')->constrained()->cascadeOnDelete()->after('tenant_id');
            }
        });
    
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};
