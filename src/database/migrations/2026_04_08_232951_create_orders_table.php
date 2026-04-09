<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique();
            $table->string('nm_id');
            $table->integer('quantity')->default(0);
            $table->decimal('total_price', 10, 2)->nullable();
            $table->string('status')->nullable();
            $table->timestamp('order_date')->nullable();
            $table->timestamps();

            $table->index('order_id');
            $table->index('nm_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
