<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tblStaffMessage', function (Blueprint $table) {
            $table->id('ID');
            $table->string('Title');
            $table->text('Body');
            $table->unsignedBigInteger('OrderID')->nullable();
            $table->string('PayLabel', 40)->nullable(); // not ready pay | pay ready
            $table->boolean('IsRead')->default(false);
            $table->timestamps();

            $table->index('IsRead');
            $table->index('OrderID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tblStaffMessage');
    }
};
