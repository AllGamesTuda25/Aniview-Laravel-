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
        Schema::table('animes', function (Blueprint $table) {

            // Adiciona a coluna image (opcional)
            if (!Schema::hasColumn('animes', 'image')) {
                $table->string('image')->nullable()->after('description');
            }

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('animes', function (Blueprint $table) {

            if (Schema::hasColumn('animes', 'image')) {
                $table->dropColumn('image');
            }

        });
    }
};
