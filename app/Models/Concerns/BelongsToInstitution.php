<?php

namespace App\Models\Concerns;

use App\Models\Institution;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

trait BelongsToInstitution
{
    public static function bootBelongsToInstitution(): void
    {
        static::addGlobalScope('institution', function (Builder $builder): void {
            $institutionId = Auth::user()?->institution_id;

            if ($institutionId) {
                $builder->where($builder->getModel()->getTable().'.institution_id', $institutionId);
            }
        });

        static::creating(function (Model $model): void {
            if (! $model->getAttribute('institution_id') && Auth::user()?->institution_id) {
                $model->setAttribute('institution_id', Auth::user()->institution_id);
            }
        });
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }
}
