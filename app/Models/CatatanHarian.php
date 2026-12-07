<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatatanHarian extends Model
{
    protected $table = 'TR_CATATAN_HARIAN';

    public $timestamps = false;

    protected $guarded = ['id'];
}