<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hazards', function (Blueprint $table): void {
            $table->string('location_name', 255)->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('hazards', function (Blueprint $table): void {
            $table->dropColumn('location_name');
        });
    }
};
