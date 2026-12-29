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
    Schema::table('countries', function (Blueprint $table) {
        $table->decimal('agriculture_usage', 10, 2)->default(0);
        $table->decimal('domestic_usage', 10, 2)->default(0);
        $table->decimal('industrial_usage', 10, 2)->default(0);
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('countries', function (Blueprint $table) {
            $table->dropColumn('agriculture_usage');
            $table->dropColumn('domestic_usage');
            $table->dropColumn('industrial_usage');
        });
    }
    
};
