<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('hazards', 'location_name')) {
            Schema::table('hazards', function (Blueprint $table): void {
                $table->dropColumn('location_name');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('hazards', 'location_name')) {
            Schema::table('hazards', function (Blueprint $table): void {
                $table->string('location_name', 255)->nullable()->after('description');
            });
        }
    }
};
