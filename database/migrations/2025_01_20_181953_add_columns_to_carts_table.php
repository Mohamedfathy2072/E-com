<?php

use App\Models\Color;
use App\Models\Size;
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
        Schema::table('carts', function (Blueprint $table) {
            $table->foreignIdFor(Color::class)->nullable()->after('product_id')->constrained()->nullOnDelete();
            $table->foreignIdFor(Size::class)->nullable()->after('color_id')->constrained()->nullOnDelete();
            $table->renameColumn('color', 'old_color');
            $table->renameColumn('size', 'old_size');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('color_id');
            $table->dropConstrainedForeignId('size_id');
            $table->renameColumn('old_color', 'color');
            $table->renameColumn('old_size', 'size');
        });
    }
};
