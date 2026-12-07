<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelompok extends Model
{
    protected $table = 'MD_KELOMPOK';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = ['id'];
}