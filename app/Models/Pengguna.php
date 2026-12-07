<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    protected $table = 'MD_PENGGUNA';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = ['id'];

    protected $hidden = ['password'];

    public function getAuthPasswordName()
    {
        return 'password';
    }
}