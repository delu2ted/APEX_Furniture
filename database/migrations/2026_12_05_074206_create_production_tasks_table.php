<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_tasks', function (Blueprint $table) {

            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->foreignId('assigned_to')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('task_name');

            $table->text('description')->nullable();

            $table->string('status')->default('pending')->index();

            $table->dateTime('scheduled_start')->nullable();

            $table->dateTime('scheduled_end')->nullable();

            $table->dateTime('actual_start')->nullable();

            $table->dateTime('actual_end')->nullable();

            $table->decimal('estimated_hours', 8, 2)->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->softDeletes();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_tasks');
    }
};