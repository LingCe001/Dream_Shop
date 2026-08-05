<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffMessage extends Model
{
    protected $table = 'tblStaffMessage';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'Title',
        'Body',
        'OrderID',
        'PayLabel',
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

    public static function notify(
        string $title,
        string $body,
        ?int $orderId = null,
        ?string $payLabel = null
    ): self {
        return self::create([
            'Title' => $title,
            'Body' => $body,
            'OrderID' => $orderId,
            'PayLabel' => $payLabel,
            'IsRead' => false,
        ]);
    }
}
