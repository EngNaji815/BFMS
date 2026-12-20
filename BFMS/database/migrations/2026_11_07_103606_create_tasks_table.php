<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
public function up(): void
{
    Schema::create('tasks', function (Blueprint $table) {
        $table->id();

        // Relationships
        $table->foreignId('project_id')
            ->constrained()
            ->cascadeOnDelete();

        $table->foreignId('employee_id')
            ->constrained()
            ->restrictOnDelete();

        // Task Information
        $table->string('title');
        $table->text('description')->nullable();

        // Priority and Status
        $table->string('priority')->default('Medium');
        $table->string('status')->default('Pending');

        // Dates
        $table->date('start_date')->nullable();
        $table->date('due_date');
        $table->timestamp('completed_at')->nullable();

        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('tasks');
}

};