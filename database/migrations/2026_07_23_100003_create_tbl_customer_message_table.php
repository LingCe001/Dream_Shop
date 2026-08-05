<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tblCustomerMessage', function (Blueprint $table) {
            $table->id('ID');
            $table->unsignedBigInteger('UserID');
            $table->string('Title');
            $table->text('Body');
            $table->unsignedBigInteger('OrderID')->nullable();
            $table->boolean('IsRead')->default(false);
            $table->timestamps();

            $table->index(['UserID', 'IsRead']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tblCustomerMessage');
    }
};
