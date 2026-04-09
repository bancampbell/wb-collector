<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesTable extends Migration
{
    public function up()
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('sale_id')->unique();
            $table->string('nm_id');
            $table->string('warehouse_name')->nullable();
            $table->integer('quantity')->default(0);
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('total_price', 10, 2)->nullable();
            $table->timestamp('sale_date')->nullable();
            $table->timestamps();

            $table->index('sale_id');
            $table->index('nm_id');
            $table->index('sale_date');
        });
    }

    public function down()
    {
        Schema::dropIfExists('sales');
    }
}
