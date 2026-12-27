<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->unique()->constrained('branches')->cascadeOnDelete();
            $table->string('store_name');
            $table->text('address')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->string('npwp', 50)->nullable();
            $table->string('logo_path')->nullable();
            $table->boolean('tax_enabled')->default(true);
            $table->decimal('tax_rate', 5, 2)->default(11.00);
            $table->unsignedTinyInteger('max_discount_percent')->default(100);
            $table->string('price_rounding', 20)->default('none');
            $table->string('invoice_format', 50)->default('TRX-YYYY-');
            $table->string('sequence_reset', 20)->default('monthly');
            $table->string('paper_size', 20)->default('88mm');
            $table->unsignedTinyInteger('printer_margin_mm')->default(5);
            $table->boolean('auto_print')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_settings');
    }
};
