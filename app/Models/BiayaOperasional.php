<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BiayaOperasional extends Model
{
    public const KATEGORI_LIST = [
        'Upah Sopir / Ongkos Angkut',
        'Upah Buruh Bongkar Muat',
        'Bahan Bakar (BBM)',
        'Perawatan Armada & Lain-lain',
    ];

    protected $table = 'biaya_operasional';

    protected $fillable = [
        'tanggal',
        'kategori',
        'keterangan',
        'jumlah',
        'bukti_transaksi',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jumlah' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
