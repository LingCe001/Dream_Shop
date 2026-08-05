<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tblOrder', function (Blueprint $table) {
            $table->id('ID');
            $table->string('InvoiceNo')->unique();
            $table->unsignedBigInteger('ProductID')->nullable();
            $table->string('ProductName');
            $table->integer('Qty');
            $table->decimal('Price', 12, 2);
            $table->decimal('TotalPrice', 12, 2);
            $table->unsignedBigInteger('CustomerUserID')->nullable();
            $table->string('CustomerName');
            $table->string('Status', 20)->default('pending'); // pending, confirmed, rejected
            $table->string('ConfirmedByName')->nullable();
            $table->timestamp('ConfirmedAt')->nullable();
            $table->text('StaffNote')->nullable();
            $table->timestamps();

            $table->index('Status');
            $table->index('CustomerUserID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tblOrder');
    }
};
