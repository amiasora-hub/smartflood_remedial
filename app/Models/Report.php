<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'user_id', 'location_id', 'water_height', 'risk_status', 'description', 'evidence_path'
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    // helper: calculate risk based on water height
    public static function calculateRisk(int $height): string
    {
        if ($height >= 100) return 'Tinggi';
        if ($height >= 50) return 'Sedang';
        return 'Rendah';
    }
}
