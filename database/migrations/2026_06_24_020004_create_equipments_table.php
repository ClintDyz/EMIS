<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('property_no')->nullable();
            $table->string('serial_no')->nullable();
            $table->string('equipment_name');
            $table->foreignUuid('category_id')->constrained('equipment_categories')->cascadeOnDelete();
            $table->foreignUuid('supplier_id')->nullable()->constrained('suppliers')->cascadeOnDelete();
            $table->foreignUuid('office_id')->nullable()->constrained('offices')->cascadeOnDelete();
            $table->string('custodian_id')->nullable();
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->text('specifications')->nullable();
            $table->date('purchase_date')->nullable();
            $table->decimal('acquisition_cost', 12, 2)->nullable();
            $table->date('warranty_expiry')->nullable();
            $table->string('status')->default('available');
            $table->text('qr_code')->nullable();
            $table->string('image')->nullable();
            $table->text('remarks')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipments');
    }
};
