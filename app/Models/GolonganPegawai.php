<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GolonganPegawai extends Model
{
    protected $table = 'MD_GOLONGAN_PEGAWAI';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = ['id'];
}