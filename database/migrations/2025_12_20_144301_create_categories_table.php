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
        if (! Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();

                $table->string('name');
                $table->string('slug')->unique();

                $table->text('description')->nullable();

                $table->string('media_type')->nullable();
                $table->string('media_path')->nullable();

                $table->string('module')->nullable()
                    ->comment('Context usage: tenant or menu');

                $table->integer('hit')->default(0);

                $table->boolean('is_active')->default(true);

                $table->userstamps();
                $table->userstampSoftDeletes();
                $table->timestamps();
                $table->softDeletes();

                // Optional indexes for future scale
                $table->index(['module', 'is_active']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
