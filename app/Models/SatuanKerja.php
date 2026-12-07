<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SatuanKerja extends Model
{
    protected $table = 'MD_SATUAN_KERJA';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = ['id'];
}
