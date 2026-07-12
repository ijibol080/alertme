<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('hazards', 'timestamp')) {
            Schema::table('hazards', function (Blueprint $table): void {
                $table->dateTime('timestamp')->useCurrent()->after('device_info');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('hazards', 'timestamp')) {
            Schema::table('hazards', function (Blueprint $table): void {
                $table->dropColumn('timestamp');
            });
        }
    }
};
