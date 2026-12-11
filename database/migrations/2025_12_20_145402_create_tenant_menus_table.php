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
        if (! Schema::hasTable('tenant_menus')) {
            Schema::create('tenant_menus', function (Blueprint $table) {
                $table->id();
                $table->foreignIdFor(\App\Models\Tenant::class, 'tenant_id')->nullable()->constrained()->cascadeOnDelete();
                $table->string('name');
                $table->string('slug');
                $table->foreignIdFor(\App\Models\Category::class, 'category_id')->nullable()->constrained()->cascadeOnDelete();
                $table->text('description')->nullable();
                $table->enum('media_type', ['image', 'video'])->default('image');
                $table->string('media_path')->nullable();
                $table->string('qr_code_path')->nullable();
                $table->decimal('price', 15, 2)->default(0);
                $table->boolean('is_available')->default(true);
                $table->integer('hit')->default(0);
                $table->decimal('rating', 2, 1)->default(0);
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
        Schema::dropIfExists('tenant_menus');
    }
};
