<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tblProduct', function (Blueprint $table) {
            $table->string('Barcode', 32)->nullable()->unique()->after('Imgae');
        });

        // Backfill barcodes for existing products: DSP + zero-padded ID
        $products = DB::table('tblProduct')->select('ID')->get();
        foreach ($products as $product) {
            DB::table('tblProduct')
                ->where('ID', $product->ID)
                ->update([
                    'Barcode' => 'DSP'.str_pad((string) $product->ID, 8, '0', STR_PAD_LEFT),
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('tblProduct', function (Blueprint $table) {
            $table->dropColumn('Barcode');
        });
    }
};
