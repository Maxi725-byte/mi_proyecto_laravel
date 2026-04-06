<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique(); // Para buscar la orden
            $table->enum('status', ['proceso', 'en ruta', 'entregado'])->default('proceso');
            $table->string('process_name')->nullable(); // Nombre del proceso
            $table->string('evidence_path')->nullable(); // Ruta de la foto
            
            // Relación con el usuario (quién creó la orden)
            // Asegúrate de que la tabla 'users' ya exista
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->softDeletes(); // Para poder archivar órdenes (Borrado lógico)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}