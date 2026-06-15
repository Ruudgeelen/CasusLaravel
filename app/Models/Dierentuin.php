<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dierentuin extends Model
{
    protected $fillable = [
        'naam',
        'locatie',
    ];

    public function verblijven()
    {
        return $this->hasMany(Verblijf::class, 'dierentuin_id');
    }
}
