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
            $table->string('donante_nombre');
            $table->string('donante_telefono')->nullable();
            $table->string('categoria');                     // ropa, juguetes, despensa, otros
            $table->string('descripcion');
            $table->unsignedInteger('cantidad')->default(1);
            $table->string('estado')->default('pendiente');  // pendiente, recibida, asignada, entregada
            $table->foreignId('familia_id')->nullable()->constrained('familias')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donaciones');
    }
};
