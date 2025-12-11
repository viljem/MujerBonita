<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vestido_imagenes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vestido_id')->constrained('vestidos')->cascadeOnDelete();
            $table->string('ruta');
            $table->string('nombre_original')->nullable();
            $table->boolean('es_principal')->default(false);
            $table->integer('orden')->default(0);
            $table->timestamps();

            $table->index('vestido_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vestido_imagenes');
    }
};
