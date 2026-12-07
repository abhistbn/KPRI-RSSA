<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterTransaksiDetail extends Model
{
    protected $table = 'TR_MASTER_TRANSAKSI_DETAIL';

    public $timestamps = false;

    protected $guarded = ['id'];
}
