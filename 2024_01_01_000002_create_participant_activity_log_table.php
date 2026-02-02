<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('participant_activity_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('participant_id')->constrained('event_participants')->onDelete('cascade');
            $table->string('action');
            $table->json('meta')->nullable();
            $table->timestamp('created_at');

            $table->index('participant_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participant_activity_log');
    }
};
