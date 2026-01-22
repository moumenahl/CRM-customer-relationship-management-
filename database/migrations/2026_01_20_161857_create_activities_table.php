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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('activity_type_id')->constrained('activity_types');
            $table->dateTime('schedule_from');
            $table->dateTime('schedule_to');
            $table->morphs('activitable'); 
            $table->string('location');
            $table->foreignId('user_id')->constrained('users');
            $table->enum('status', ['Pending', 'Completed', 'Cancelled'])->default('Pending');
            $table->boolean('reminder_sent')->default(false);
            $table->timestamp('reminder_sent_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
