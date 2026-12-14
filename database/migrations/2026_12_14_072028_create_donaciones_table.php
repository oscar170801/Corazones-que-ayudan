<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donaciones', function (Blueprint $table) {
            $table->id();
            $table->string('donante_nombre', 120);
            $table->string('telefono', 20)->nullable();
            $table->string('categoria', 40);
            $table->string('descripcion', 255);
            $table->integer('cantidad')->default(1);
            $table->string('estado', 30)->default('Pendiente');
            $table->foreignId('familia_id')
                ->nullable()
                ->constrained('familias')
                ->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donaciones');
    }
};
