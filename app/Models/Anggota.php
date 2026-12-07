<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $table = 'MD_ANGGOTA';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function statusAnggota()
    {
        return $this->belongsTo(
            \App\Models\StatusAnggota::class,
            'id_status_anggota',
            'id'
        );
    }
}
