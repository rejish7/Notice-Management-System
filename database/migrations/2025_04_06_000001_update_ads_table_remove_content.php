<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ads', function (Blueprint $table) {
            $table->dropColumn('content');
            $table->string('position')->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->change();
        });

        // Update existing positions to ensure they are valid
        DB::table('ads')->whereNotIn('position', ['header', 'footer', 'sidebar'])
            ->update(['position' => 'sidebar']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ads', function (Blueprint $table) {
            $table->text('content')->nullable();
            $table->string('position')->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->change();
        });
    }
};