<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mantenimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vestido_id')->constrained('vestidos')->cascadeOnDelete();
            $table->foreignId('renta_id')->nullable()->constrained('rentas')->nullOnDelete();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('tipo', 30); // limpieza, reparacion, ajuste, planchado
            $table->text('descripcion');
            $table->decimal('costo', 10, 2)->default(0);
            $table->string('proveedor', 100)->nullable();
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->string('estado', 20)->default('pendiente'); // pendiente, en_proceso, completado
            $table->text('notas')->nullable();
            $table->timestamps();

            $table->index('vestido_id');
            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mantenimientos');
    }
};
