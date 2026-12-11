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
        if (! Schema::hasTable('page_hit_dailies')) {
            Schema::create('page_hit_dailies', function (Blueprint $table) {
                $table->id();

                $table->morphs('hitable');
                $table->date('date');

                $table->unsignedInteger('hit')->default(0);

                $table->unique(['hitable_type', 'hitable_id', 'date']);

                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_hit_dailies');
    }
};
