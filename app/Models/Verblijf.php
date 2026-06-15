<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Verblijf extends Model
{
    public function dieren()
    {
        return $this->hasMany(Dieren::class, 'verblijf_id');
    }
}
