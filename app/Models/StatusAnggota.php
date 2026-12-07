<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusAnggota extends Model
{
    protected $table = 'MD_STATUS_ANGGOTA';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = ['id'];
}