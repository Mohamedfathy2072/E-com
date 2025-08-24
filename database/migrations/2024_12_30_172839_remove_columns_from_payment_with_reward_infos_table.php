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
            $table->dropColumn('email');
            $table->dropColumn('city');
            $table->dropColumn('address');
            $table->renameColumn('phone', 'card_holder_phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_with_reward_infos', function (Blueprint $table) {
            $table->string('email')->nullable()->after('card_holder_phone');
            $table->string('city')->nullable()->after('email');
            $table->string('address')->nullable()->after('city');
            $table->renameColumn('card_holder_phone', 'phone');
        });
    }
};
