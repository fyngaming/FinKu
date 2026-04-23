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
        Schema::table('accounts', function (Blueprint $table) {
            $table->boolean('is_locked')->default(false)->after('balance');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('wishlist_id')->nullable()->constrained()->nullOnDelete()->after('category_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->dropColumn('is_locked');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['wishlist_id']);
            $table->dropColumn('wishlist_id');
        });
    }
};
