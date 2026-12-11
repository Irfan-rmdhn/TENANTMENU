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
        if (! Schema::hasTable('page_hits')) {
            Schema::create('page_hits', function (Blueprint $table) {
                $table->id();

                $table->morphs('hitable'); // hitable_id & hitable_type

                $table->string('ip_address', 45)->nullable();
                $table->string('user_agent')->nullable();
                $table->string('referrer')->nullable();

                $table->timestamps();

                // $table->index(['hitable_type', 'hitable_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_hits');
    }
};
