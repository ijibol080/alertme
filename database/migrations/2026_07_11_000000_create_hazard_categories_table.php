<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hazard_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100)->unique();
            $table->timestamps();
        });

        DB::table('hazard_categories')->insert([
            ['name' => 'Road Hazards', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Environmental Hazards', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Building Hazards', 'created_at' => now(), 'updated_at' => now()],
        ]);

        if (in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE hazards MODIFY category VARCHAR(100) NOT NULL');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('hazard_categories');
    }
};
