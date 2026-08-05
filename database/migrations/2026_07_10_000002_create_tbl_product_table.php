<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tblProduct', function (Blueprint $table) {
            $table->id('ID');
            $table->string('Name');
            $table->integer('Qty')->default(0);
            $table->unsignedBigInteger('Category');
            $table->decimal('Price', 12, 2);
            $table->string('Imgae')->nullable();
            $table->timestamps();

            $table->foreign('Category')
                  ->references('ID')
                  ->on('tblCategory')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tblProduct');
    }
};
