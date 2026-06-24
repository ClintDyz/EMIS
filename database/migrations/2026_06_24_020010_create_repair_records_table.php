<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repair_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('equipment_id')->constrained('equipments')->cascadeOnDelete();
            $table->string('reported_by');
            $table->date('reported_date');
            $table->text('issue_description');
            $table->string('technician')->nullable();
            $table->date('repair_date')->nullable();
            $table->decimal('repair_cost', 12, 2)->nullable();
            $table->string('status')->default('pending');
            $table->text('remarks')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repair_records');
    }
};
