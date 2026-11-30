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
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('title');
        $table->decimal('amount', 10, 2);
        $table->enum('type', ['entrada', 'saida']);
        $table->string('category')->nullable();
        $table->date('date');
        $table->enum('status', ['pago', 'pendente'])->default('pago');
        $table->enum('priority', ['baixa', 'media', 'alta'])->default('media');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
