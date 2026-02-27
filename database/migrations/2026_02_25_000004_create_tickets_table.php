<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('call_id')->constrained('calls')->onDelete('cascade');
            $table->string('triage_engine_id', 100)->default('triage_v2.1');
            $table->enum('status', ['backlog', 'in_progress', 'resolved', 'escalated'])->default('backlog');
            $table->enum('priority', ['low', 'medium', 'high', 'emergency'])->default('medium');
            $table->enum('category', ['maintenance', 'bus_route', 'water', 'electricity', 'sanitation', 'other'])->default('other');
            $table->text('description');
            $table->unsignedBigInteger('assigned_agent_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
