<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accesorios', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 50)->unique();
            $table->string('nombre', 200);
            $table->text('descripcion')->nullable();
            $table->string('tipo', 50); // velo, tiara, joyeria, zapatos, bolso, etc.
            $table->decimal('precio_renta', 10, 2);
            $table->decimal('deposito', 10, 2)->default(0);
            $table->string('estado', 20)->default('disponible');
            $table->string('condicion', 20)->default('excelente');
            $table->string('imagen')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // Tabla pivote para accesorios incluidos en una renta
        Schema::create('renta_accesorios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('renta_id')->constrained('rentas')->cascadeOnDelete();
            $table->foreignId('accesorio_id')->constrained('accesorios')->restrictOnDelete();
            $table->decimal('precio', 10, 2);
            $table->boolean('incluido')->default(false); // Si va incluido sin costo extra
            $table->timestamps();

            $table->unique(['renta_id', 'accesorio_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('renta_accesorios');
        Schema::dropIfExists('accesorios');
    }
};
