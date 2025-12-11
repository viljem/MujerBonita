<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vestidos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 50)->unique(); // Código interno del vestido
            $table->string('nombre', 200);
            $table->text('descripcion')->nullable();
            $table->foreignId('categoria_id')->constrained('categorias')->restrictOnDelete();
            $table->foreignId('talla_id')->constrained('tallas')->restrictOnDelete();
            $table->foreignId('color_id')->constrained('colores')->restrictOnDelete();
            $table->string('marca', 100)->nullable();
            $table->decimal('precio_renta', 10, 2);
            $table->decimal('precio_venta', 10, 2)->nullable();
            $table->decimal('deposito', 10, 2)->default(0);
            $table->decimal('costo_adquisicion', 10, 2)->nullable();
            $table->date('fecha_adquisicion')->nullable();
            $table->string('estado', 20)->default('disponible'); // disponible, rentado, mantenimiento, vendido, baja
            $table->string('condicion', 20)->default('excelente'); // excelente, bueno, regular, malo
            $table->text('caracteristicas')->nullable(); // JSON con características adicionales
            $table->integer('veces_rentado')->default(0);
            $table->string('ubicacion', 100)->nullable(); // Ubicación física en tienda
            $table->text('notas')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('estado');
            $table->index('categoria_id');
            $table->index(['estado', 'categoria_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vestidos');
    }
};
