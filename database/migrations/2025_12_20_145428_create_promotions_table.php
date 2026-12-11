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
        if (! Schema::hasTable('promotions')) {
            Schema::create('promotions', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug');
                $table->foreignIdFor(\App\Models\Category::class, 'category_id')->nullable()->constrained()->cascadeOnDelete();
                $table->text('description')->nullable();
                $table->string('promo_type')->nullable();
                $table->string('value')->nullable();
                $table->string('image')->nullable();
                $table->integer('hit')->default(0);
                $table->string('qr_code_path')->nullable();
                $table->timestamp('start_date');
                $table->timestamp('end_date');
                $table->boolean('is_active')->default(true);
                $table->userstamps();
                $table->userstampSoftDeletes();
                $table->timestamps();   
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
