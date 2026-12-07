<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterTransaksi extends Model
{
    protected $table = 'TR_MASTER_TRANSAKSI';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = ['id'];
}
