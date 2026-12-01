<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rts', function (Blueprint $table) {
            $table->unsignedInteger('suara_lawan')->default(0)->after('dpt');
        });
    }

    public function down(): void
    {
        Schema::table('rts', function (Blueprint $table) {
            $table->dropColumn('suara_lawan');
        });
    }
};
