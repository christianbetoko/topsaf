<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        
        'city',
        'address',
        'country',
        'latitude',
        'longitude',
        'image',
        'is_active',
    ];
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /** Nom de ville homogène : « LUBUMBASHI », « Territoire de Sakania » → « Lubumbashi », « Sakania » */
    public function cityName(): string
    {
        $city = preg_replace('/^(terr\w*toire|localit\S*)\s+(de\s+|d[\'’]\s*)?/iu', '', trim((string) $this->city));

        return mb_convert_case(mb_strtolower(trim($city)), MB_CASE_TITLE);
    }

    public function mapUrl(): string
    {
        $query = $this->latitude && $this->longitude
            ? $this->latitude.','.$this->longitude
            : implode(', ', array_filter(array_map('trim', [(string) $this->address, (string) $this->city, (string) $this->country])));

        return 'https://www.google.com/maps/search/?api=1&query='.urlencode($query);
    }
}
