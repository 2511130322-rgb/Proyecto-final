<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('restaurant_table_id')->nullable()->constrained('restaurant_tables')->nullOnDelete();
            $table->string('customer_name', 150);
            $table->string('phone', 30);
            $table->string('email', 150);
            $table->date('reservation_date');
            $table->time('reservation_time');
            $table->unsignedTinyInteger('people_count');
            $table->enum('status', ['pendiente', 'confirmada', 'cancelada', 'completada'])->default('pendiente')->index();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['reservation_date', 'reservation_time']);
            $table->index(['restaurant_table_id', 'reservation_date', 'reservation_time'], 'reservations_table_datetime_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
