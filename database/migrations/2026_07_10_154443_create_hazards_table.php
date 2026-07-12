<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hazards', function (Blueprint $table) {
            $table->id();
            $table->string('user_name', 100)->nullable();
            $table->enum('category', ['Road Hazards', 'Environmental Hazards', 'Building Hazards']);
            $table->text('description');
            $table->double('latitude', 10, 6)->default(0.0);
            $table->double('longitude', 10, 6)->default(0.0);
            $table->string('device_info')->default('Web Browser');
            $table->dateTime('timestamp')->useCurrent();
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hazards');
    }
};
