<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Carbon;

class Dieren extends Model
{
    public const STATUS_OPTIONS = [
        'nieuw' => 'Nieuw',
        'gezond' => 'Gezond',
        'ziek' => 'Ziek',
        'in_quarantaine' => 'In quarantaine',
        'onder_observatie' => 'Onder observatie',
        'herstellend' => 'Herstellend',
        'overleden' => 'Overleden',
    ];

    protected $casts = [
        'geboortedatum' => 'date',
    ];

    public static function statuses(): array
    {
        return self::STATUS_OPTIONS;
    }

    public function verblijf()
    {
        return $this->belongsTo(Verblijf::class, 'verblijf_id');
    }

    public function getLeeftijdAttribute()
    {
        if (!$this->geboortedatum) return null;
        return $this->geboortedatum instanceof Carbon
            ? $this->geboortedatum->age
            : Carbon::parse($this->geboortedatum)->age;
    }

    public function getStatusLabelAttribute()
    {
        if (!$this->status) {
            return 'Geen status';
        }

        return self::STATUS_OPTIONS[$this->status] ?? ucfirst(str_replace('_', ' ', (string) $this->status));
    }
}
