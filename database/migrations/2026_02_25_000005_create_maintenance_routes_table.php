<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_routes', function (Blueprint $table) {
            $table->id();
            $table->string('area_name', 200);
            $table->enum('status', ['active', 'pending', 'completed'])->default('pending');
            $table->date('scheduled_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_routes');
    }
};
