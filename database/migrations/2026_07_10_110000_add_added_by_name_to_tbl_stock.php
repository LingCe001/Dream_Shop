<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tblStock', function (Blueprint $table) {
            $table->string('AddedByName')->nullable()->after('Date');
        });
    }

    public function down(): void
    {
        Schema::table('tblStock', function (Blueprint $table) {
            $table->dropColumn('AddedByName');
        });
    }
};
