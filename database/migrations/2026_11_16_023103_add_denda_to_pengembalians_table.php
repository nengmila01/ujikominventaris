
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengembalians', function (Blueprint $table) {
            $table->unsignedBigInteger('denda_keterlambatan')->default(0);
            $table->unsignedBigInteger('denda_kerusakan')->default(0);
            $table->unsignedBigInteger('total_denda')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('pengembalians', function (Blueprint $table) {
            $table->dropColumn([
                'denda_keterlambatan',
                'denda_kerusakan',
                'total_denda',
            ]);
        });
    }
};
