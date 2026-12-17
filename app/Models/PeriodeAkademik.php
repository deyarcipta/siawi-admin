<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeriodeAkademik extends Model
{
    use HasFactory;

    protected $table = 'periode_akademik';
    protected $primaryKey = 'id_periode';
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'archived_modules' => 'array',
        'archived_at' => 'datetime',
    ];

    public static function active(): ?self
    {
        return static::where('is_active', true)->latest('id_periode')->first();
    }

    public function getLabelAttribute(): string
    {
        return trim($this->tahun_ajaran . ' - Semester ' . $this->semester);
    }
}
