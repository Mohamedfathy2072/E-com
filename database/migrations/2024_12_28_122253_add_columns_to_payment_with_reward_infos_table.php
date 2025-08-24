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
        Schema::table('payment_with_reward_infos', function (Blueprint $table) {
            $table->renameColumn('name', 'card_holder_name');
            $table->string('bank_name')->nullable()->after('client_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_with_reward_infos', function (Blueprint $table) {
            $table->renameColumn('card_holder_name', 'name');
            $table->dropColumn('bank_name');
        });
    }
};
