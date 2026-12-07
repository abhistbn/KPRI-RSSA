<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PinjamanAngsuran extends Model
{
    protected $table = 'TR_PINJAMAN_ANGSURAN';

    protected $primaryKey = 'id';

    protected $fillable = [
        'id_pinjaman',
        'angsuran_ke',
        'tanggal_jatuh_tempo',
        'nominal_angsuran',
        'tanggal_bayar',
        'nominal_dibayar',
        'bukti_pembayaran',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_jatuh_tempo' => 'date',
        'tanggal_bayar' => 'date',
        'nominal_angsuran' => 'decimal:2',
        'nominal_dibayar' => 'decimal:2',
    ];

    public function pinjaman(): BelongsTo
    {
        return $this->belongsTo(Pinjaman::class, 'id_pinjaman', 'id');
    }
}
