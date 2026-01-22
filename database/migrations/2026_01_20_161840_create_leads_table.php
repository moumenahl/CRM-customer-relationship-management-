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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->text('description')->nullable();
            $table->foreignId('source_id')->constrained('lead_sources');
            $table->foreignId('type_id')->constrained('lead_types');
            $table->date('expected_close_date')->nullable();
            $table->decimal('lead_value', 12, 2)->nullable();
            $table->foreignId('sales_owner_id')->constrained('users');
            $table->foreignId('person_id')->constrained('people')->onDelete('cascade');;
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
