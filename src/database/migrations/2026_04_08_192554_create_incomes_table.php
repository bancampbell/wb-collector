<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIncomesTable extends Migration
{
    public function up()
    {
        Schema::create('incomes', function (Blueprint $table) {
            $table->id();
            $table->string('income_id')->unique();
            $table->string('nm_id');
            $table->string('warehouse_name')->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->string('type')->nullable();
            $table->timestamp('income_date')->nullable();
            $table->timestamps();

            $table->index('income_id');
            $table->index('nm_id');
            $table->index('income_date');
        });
    }

    public function down()
    {
        Schema::dropIfExists('incomes');
    }
}
