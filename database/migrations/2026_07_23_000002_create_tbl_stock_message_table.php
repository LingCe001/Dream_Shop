<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tblStockMessage', function (Blueprint $table) {
            $table->id('ID');
            $table->unsignedBigInteger('ProductID')->nullable();
            $table->string('ProductName');
            $table->integer('CurrentQty')->default(0);
            $table->text('Message');
            $table->unsignedBigInteger('FromUserID')->nullable();
            $table->string('FromUserName');
            $table->string('Status', 20)->default('pending'); // pending, read, done
            $table->timestamps();

            $table->index('Status');
            $table->index('ProductID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tblStockMessage');
    }
};
