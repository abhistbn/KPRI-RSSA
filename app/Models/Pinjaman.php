<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pinjaman extends Model
{
    protected $table = 'TR_PINJAMAN';

    protected $primaryKey = 'id';

    protected $fillable = [
        'id_anggota',
        'nomor_pinjaman',
        'nama_pinjaman',
        'kode_pinjaman',
        'tanggal_pengajuan',
        'tanggal_pencairan',
        'nominal_pinjaman',
        'jumlah_angsuran',
        'nominal_angsuran',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
        'tanggal_pencairan' => 'date',
        'nominal_pinjaman' => 'decimal:2',
        'nominal_angsuran' => 'decimal:2',
    ];

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'id_anggota', 'id');
    }

    public function angsuran(): HasMany
    {
        return $this->hasMany(PinjamanAngsuran::class, 'id_pinjaman', 'id');
    }
}
