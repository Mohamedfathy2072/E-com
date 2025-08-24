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
        Schema::table('delivery_charges', function (Blueprint $table) {
            $table->dropColumn('name');
            $table->dropColumn('min_qty');
            $table->dropColumn('max_qty');
            $table->string('area')->nullable()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('delivery_charges', function (Blueprint $table) {
            $table->string('name')->nullable()->after('id');
            $table->integer('min_qty')->nullable()->after('name');
            $table->integer('max_qty')->nullable()->after('min_qty');
            $table->dropColumn('area');
        });
    }
};
