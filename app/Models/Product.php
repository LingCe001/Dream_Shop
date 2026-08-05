<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $table = 'tblProduct';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'Name',
        'Qty',
        'Category',
        'Price',
        'Imgae',
        'Barcode',
    ];

    protected function casts(): array
    {
        return [
            'Price' => 'decimal:2',
            'Qty' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'Category', 'ID');
    }

    /**
     * Public URL for the product image stored under category folder.
     */
    public function imageUrl(): ?string
    {
        if (! $this->Imgae) {
            return null;
        }

        $folder = $this->category?->Name ?? 'Shirt';

        return asset('img/'.$folder.'/'.$this->Imgae);
    }

    public function isLowStock(int $threshold = 5): bool
    {
        return (int) $this->Qty < $threshold;
    }

    /**
     * Generate a unique barcode for a product (CODE128-friendly).
     * Format: DSP + 8-digit zero-padded ID (e.g. DSP00000042).
     */
    public static function makeBarcodeForId(int|string $id): string
    {
        return 'DSP'.str_pad((string) $id, 8, '0', STR_PAD_LEFT);
    }

    /**
     * Ensure this product has a barcode; assign one if missing.
     */
    public function ensureBarcode(): string
    {
        if ($this->Barcode) {
            return $this->Barcode;
        }

        $code = self::makeBarcodeForId($this->ID);

        // Extremely unlikely collision; keep unique if IDs remapped
        $n = 0;
        while (self::where('Barcode', $code)->where('ID', '!=', $this->ID)->exists()) {
            $n++;
            $code = self::makeBarcodeForId($this->ID).$n;
        }

        $this->forceFill(['Barcode' => $code])->save();

        return $code;
    }
}
