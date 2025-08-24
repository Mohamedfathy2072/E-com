<?php

use App\Models\City;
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
        Schema::table('addresses', function (Blueprint $table) {
            $table->foreignIdFor(City::class)->nullable()->after('customer_id')->constrained()->nullOnDelete();
            $table->dropColumn('area');
            $table->dropColumn('road_no');
            $table->dropColumn('flat_no');
            $table->dropColumn('house_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('addresses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('city_id');
            $table->string('area')->nullable();
            $table->string('road_no')->nullable();
            $table->string('flat_no')->nullable();
            $table->string('house_no')->nullable();
        });
    }
};
