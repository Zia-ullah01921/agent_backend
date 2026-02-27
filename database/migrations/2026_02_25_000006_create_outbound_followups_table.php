<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('outbound_followups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('original_call_id')->constrained('calls')->onDelete('cascade');
            $table->enum('status', ['pending', 'called', 'failed', 'completed'])->default('pending');
            $table->unsignedTinyInteger('retry_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('outbound_followups');
    }
};
