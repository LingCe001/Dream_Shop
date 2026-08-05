<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMessage extends Model
{
    protected $table = 'tblStockMessage';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'ProductID',
        'ProductName',
        'CurrentQty',
        'Message',
        'FromUserID',
        'FromUserName',
        'Status',
    ];

    protected function casts(): array
    {
        return [
            'CurrentQty' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'ProductID', 'ID');
    }

    public function isPending(): bool
    {
        return $this->Status === 'pending';
    }

    public function isDone(): bool
    {
        return $this->Status === 'done';
    }
}
