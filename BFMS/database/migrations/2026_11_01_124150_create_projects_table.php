<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
{
    Schema::create('projects', function (Blueprint $table) {
        $table->id();

        $table->string('project_code')->unique();
        $table->string('name');
        $table->text('description')->nullable();
        $table->string('location')->nullable();

        $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();

        $table->foreignId('manager_id')
            ->constrained('managers')
            ->restrictOnDelete();

        $table->date('planned_start_date');
        $table->date('planned_end_date')->nullable();

        $table->string('status')->default('Pending');

        $table->decimal('estimated_budget', 15, 2)->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};