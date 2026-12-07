<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KodeRekening extends Model
{
    protected $table = 'MD_KODE_REKENING';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $guarded = ['id'];
}
