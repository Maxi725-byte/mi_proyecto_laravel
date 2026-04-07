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
        $table->string('invoice_number')->unique(); // ESTA ES LA QUE FALTA
        $table->string('status')->default('proceso');
        $table->string('process_name')->nullable();
        $table->string('evidence_path')->nullable();
        $table->foreignId('user_id')->nullable()->constrained();
        $table->softDeletes(); // Para el archivado lógico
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