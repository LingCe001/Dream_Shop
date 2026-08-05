<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $table = 'tblSale';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'ProductName',
        'Qty',
        'Price',
        'TotalPrice',
        'SoldByName',
    ];

    protected function casts(): array
    {
        return [
            'Price' => 'decimal:2',
            'TotalPrice' => 'decimal:2',
            'Qty' => 'integer',
        ];
    }
}
