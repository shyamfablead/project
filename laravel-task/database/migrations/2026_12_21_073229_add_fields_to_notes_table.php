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
         Schema::table('notes', function (Blueprint $table) {

        $table->foreignId('category_id')
              ->nullable()
              ->constrained('categories')
              ->nullOnDelete();

        $table->string('title')->nullable();

        $table->text('description')->nullable();

        $table->boolean('is_completed')->default(false);

    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notes', function (Blueprint $table) {

        $table->dropConstrainedForeignId('category_id');

        $table->dropColumn([
            'title',
            'description',
            'is_completed',
        ]);

    });
    }
};
