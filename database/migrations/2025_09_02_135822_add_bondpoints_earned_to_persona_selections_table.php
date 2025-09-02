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
        Schema::table('persona_selections', function (Blueprint $table) {
            $table->integer('bondpoints_earned')->default(0)->after('persona_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('persona_selections', function (Blueprint $table) {
            $table->dropColumn('bondpoints_earned');
        });
    }
};
