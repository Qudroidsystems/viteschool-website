<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

/** Shared by everything the admin portal manages: published records, sort order, slugs. */
trait SiteRecord
{
    public static function bootSiteRecord(): void
    {
        static::saving(function ($model) {
            if (! in_array('slug', $model->slugged ?? [], true)) {
                return;
            }
            $source = $model->slug ?: ($model->name ?? $model->title);
            $base = Str::slug($source) ?: Str::lower(Str::random(8));
            $slug = $base;
            for ($i = 2; static::where('slug', $slug)->whereKeyNot($model->getKey() ?? 0)->exists(); $i++) {
                $slug = "$base-$i";
            }
            $model->slug = $slug;
        });
    }

    public function scopeLive(Builder $q): void
    {
        $q->where($this->getTable().'.is_published', true);
    }

    public function scopeSorted(Builder $q): void
    {
        $q->orderBy($this->getTable().'.sort')->orderBy($this->getTable().'.id');
    }

    /** A text field with one item per line, as an array. */
    public function lines(string $field): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->$field))));
    }
}
