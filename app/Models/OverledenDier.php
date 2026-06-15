<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OverledenDier extends Model
{
    use HasFactory;

    protected $table = 'overleden_dieren';

    protected $fillable = [
        'naam',
        'diersoort',
        'geboortedatum',
        'geslacht',
        'status',
        'verblijf_id',
        'image',
        'overlijdensdatum',
        'opmerking',
    ];
}
