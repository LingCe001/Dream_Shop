<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tblStock', function (Blueprint $table) {
            $table->id('ID');
            $table->string('ProductName');
            $table->integer('Qty');
            $table->date('Date');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tblStock');
    }
};
