<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('equipment_id')->constrained('equipments')->cascadeOnDelete();
            $table->date('maintenance_date');
            $table->string('technician');
            $table->string('maintenance_type');
            $table->text('findings')->nullable();
            $table->text('action_taken')->nullable();
            $table->decimal('cost', 12, 2)->nullable();
            $table->date('next_schedule')->nullable();
            $table->string('attachment')->nullable();
            $table->text('remarks')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_records');
    }
};
