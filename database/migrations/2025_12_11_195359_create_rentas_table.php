<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rentas', function (Blueprint $table) {
            $table->id();
            $table->string('folio', 20)->unique();
            $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->foreignId('vestido_id')->constrained('vestidos')->restrictOnDelete();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete(); // Empleado que registró

            // Fechas importantes
            $table->date('fecha_evento');
            $table->dateTime('fecha_entrega'); // Cuando se entrega al cliente
            $table->dateTime('fecha_devolucion_esperada');
            $table->dateTime('fecha_devolucion_real')->nullable();

            // Montos
            $table->decimal('precio_renta', 10, 2);
            $table->decimal('deposito', 10, 2)->default(0);
            $table->decimal('descuento', 10, 2)->default(0);
            $table->decimal('cargo_extra', 10, 2)->default(0); // Por daños, retraso, etc.
            $table->text('motivo_cargo_extra')->nullable();
            $table->decimal('total', 10, 2);

            // Estado
            $table->string('estado', 20)->default('reservada');
            // reservada, confirmada, entregada, devuelta, cancelada, vencida

            // Información adicional
            $table->text('medidas_cliente')->nullable(); // JSON con medidas
            $table->text('ajustes_requeridos')->nullable();
            $table->text('condicion_entrega')->nullable();
            $table->text('condicion_devolucion')->nullable();
            $table->text('notas')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('estado');
            $table->index('fecha_evento');
            $table->index('fecha_devolucion_esperada');
            $table->index(['cliente_id', 'estado']);
            $table->index(['vestido_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rentas');
    }
};
