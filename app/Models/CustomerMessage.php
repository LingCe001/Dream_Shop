<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerMessage extends Model
{
    protected $table = 'tblCustomerMessage';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'UserID',
        'Title',
        'Body',
        'OrderID',
        'IsRead',
    ];

    protected function casts(): array
    {
        return [
            'IsRead' => 'boolean',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'OrderID', 'ID');
    }

    public static function notify(int $userId, string $title, string $body, ?int $orderId = null): self
    {
        return self::create([
            'UserID' => $userId,
            'Title' => $title,
            'Body' => $body,
            'OrderID' => $orderId,
            'IsRead' => false,
        ]);
    }
}
