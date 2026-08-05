<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tblSale', function (Blueprint $table) {
            $table->id('ID');
            $table->string('ProductName');
            $table->integer('Qty');
            $table->decimal('Price', 12, 2);
            $table->decimal('TotalPrice', 12, 2);
            $table->string('SoldByName');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tblSale');
    }
};
