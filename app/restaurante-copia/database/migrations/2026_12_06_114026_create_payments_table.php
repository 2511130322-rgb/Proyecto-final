<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // cajero que registra
            $table->enum('method', ['efectivo', 'tarjeta', 'transferencia'])->index();
            $table->decimal('amount', 10, 2); // total pagado del pedido
            $table->decimal('received_amount', 10, 2)->nullable(); // monto recibido (efectivo)
            $table->decimal('change_amount', 10, 2)->default(0);
            $table->string('reference', 100)->nullable(); // nro operación/tarjeta
            $table->enum('status', ['pagado', 'anulado'])->default('pagado')->index();
            $table->timestamp('paid_at')->useCurrent()->index();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['method', 'paid_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
