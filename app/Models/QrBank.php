<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class QrBank extends Model
{
    protected $table = 'tblQrBank';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'BankName',
        'AccountName',
        'AccountNumber',
        'Image',
        'Note',
        'IsActive',
    ];

    protected function casts(): array
    {
        return [
            'IsActive' => 'boolean',
        ];
    }

    public function imageUrl(): ?string
    {
        if (! $this->Image) {
            return null;
        }

        return route('qr-bank.image', $this);
    }

    public function imageExists(): bool
    {
        return $this->Image && Storage::disk('qr_bank')->exists($this->Image);
    }
}
