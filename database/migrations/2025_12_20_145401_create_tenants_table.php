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
        if (! Schema::hasTable('tenants')) {
            Schema::create('tenants', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug');
                $table->foreignIdFor(\App\Models\Category::class, 'category_id')->nullable()->constrained()->cascadeOnDelete();
                $table->text('description')->nullable();
                $table->string('photo')->nullable();
                $table->string('whatsapp_number')->nullable();
                $table->integer('hit')->default(0);
                $table->string('qr_code_path')->nullable();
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
        Schema::dropIfExists('tenants');
    }
};
