<?php

namespace App\Traits;

use App\Models\PeriodeAkademik;
use Illuminate\Database\Eloquent\Builder;

trait ArchivableByPeriode
{
    public static function bootArchivableByPeriode(): void
    {
        static::addGlobalScope('activeOnly', function (Builder $builder) {
            $table = $builder->getModel()->getTable();
            $builder->whereNull($table . '.archived_periode_id');
        });
    }

    public function scopeWithArchived(Builder $query): Builder
    {
        return $query->withoutGlobalScope('activeOnly');
    }

    public function scopeOnlyArchived(Builder $query, ?int $periodeId = null): Builder
    {
        $table = $query->getModel()->getTable();
        $q = $query->withoutGlobalScope('activeOnly')->whereNotNull($table . '.archived_periode_id');

        if ($periodeId !== null) {
            $q->where($table . '.archived_periode_id', $periodeId);
        }

        return $q;
    }

    public function archivedPeriode()
    {
        return $this->belongsTo(PeriodeAkademik::class, 'archived_periode_id', 'id_periode');
    }
}
