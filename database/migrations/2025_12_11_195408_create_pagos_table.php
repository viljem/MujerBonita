<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('renta_id')->constrained('rentas')->cascadeOnDelete();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('monto', 10, 2);
            $table->string('tipo', 20); // anticipo, liquidacion, deposito, devolucion_deposito
            $table->string('metodo_pago', 30); // efectivo, tarjeta, transferencia
            $table->string('referencia', 100)->nullable(); // Referencia de transacción
            $table->text('notas')->nullable();
            $table->dateTime('fecha_pago');
            $table->timestamps();

            $table->index('renta_id');
            $table->index('tipo');
            $table->index('fecha_pago');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
