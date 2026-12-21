<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('price_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('price_id')->nullable()->constrained('prices')->nullOnDelete();
            $table->string('product_name');
            $table->decimal('price', 12, 2);
            $table->string('unit')->default('kg');
            $table->text('description')->nullable();
            $table->date('recorded_at');
            $table->timestamps();

            $table->index('recorded_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('price_histories');
    }
};
