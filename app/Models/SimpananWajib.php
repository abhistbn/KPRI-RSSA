<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SimpananWajib extends Model
{
    protected $table = 'TR_SIMPANAN_WAJIB';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = ['id'];
}
