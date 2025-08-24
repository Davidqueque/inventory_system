<?php
// database/migrations/xxxx_xx_xx_create_stock_movements_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained();
            $table->foreignId('supplier_id')->nullable()->constrained();
            $table->foreignId('user_id')->constrained(); // who recorded this movement
            $table->enum('type', ['in', 'out']); // stock masuk atau keluar
            $table->integer('quantity');
            $table->decimal('unit_price', 15, 2)->nullable();
            $table->text('notes')->nullable();
            $table->string('reference')->nullable(); // nomor PO, SO, dll
            $table->timestamp('movement_date');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('stock_movements');
    }
};
