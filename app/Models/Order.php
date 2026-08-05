<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $table = 'tblOrder';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'InvoiceNo',
        'ProductID',
        'ProductName',
        'Qty',
        'Price',
        'TotalPrice',
        'CustomerUserID',
        'CustomerName',
        'Status',
        'ConfirmedByName',
        'ConfirmedAt',
        'StaffNote',
    ];

    protected function casts(): array
    {
        return [
            'Price' => 'decimal:2',
            'TotalPrice' => 'decimal:2',
            'Qty' => 'integer',
            'ConfirmedAt' => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'ProductID', 'ID');
    }

    /** Waiting for customer to press Pay (not ready pay). */
    public function isPending(): bool
    {
        return $this->Status === 'pending';
    }

    /** Customer pressed Pay — ready for staff to confirm. */
    public function isPayReady(): bool
    {
        return $this->Status === 'pay_ready';
    }

    public function isConfirmed(): bool
    {
        return $this->Status === 'confirmed';
    }

    public function isRejected(): bool
    {
        return $this->Status === 'rejected';
    }

    /** Still open (not finished). */
    public function isOpen(): bool
    {
        return $this->isPending() || $this->isPayReady();
    }

    public function payLabel(): string
    {
        return match ($this->Status) {
            'pay_ready' => 'Pay ready',
            'confirmed' => 'Confirmed',
            'rejected' => 'Rejected',
            default => 'Not ready pay',
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->Status) {
            'pay_ready' => 'info',
            'confirmed' => 'success',
            'rejected' => 'danger',
            default => 'warning',
        };
    }

    public static function generateInvoiceNo(): string
    {
        do {
            $no = 'INV-'.now()->format('Ymd').'-'.strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        } while (self::where('InvoiceNo', $no)->exists());

        return $no;
    }
}
