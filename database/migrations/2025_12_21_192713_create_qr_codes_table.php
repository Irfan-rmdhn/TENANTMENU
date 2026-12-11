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
        if (! Schema::hasTable('qr_codes')) {
            Schema::create('qr_codes', function (Blueprint $table) {
                $table->id();

                $table->morphs('qrable');
                // qrable_id, qrable_type

                $table->string('payload');     // text yang di-encode
                $table->string('path');   // storage path
                $table->string('hash')->unique(); // deduplication

                $table->string('style')->default('dot');
                $table->string('eye')->default('rounded');
                $table->unsignedSmallInteger('size')->default(200);

                $table->boolean('is_primary')->default(false);

                $table->timestamps();

                $table->unique(['qrable_type', 'qrable_id', 'hash']);
                $table->index(['qrable_type', 'qrable_id', 'is_primary']);
            });

        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qr_codes');
    }
};
