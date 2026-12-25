<?php

namespace App\Models;

use App\Models\Concerns\SiteRecord;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use SiteRecord;

    protected $guarded = ['id'];

    protected array $slugged = ['slug'];

    protected $casts = ['is_published' => 'boolean', 'published_on' => 'date'];

    public function scopeSorted($q): void
    {
        $q->orderByDesc('published_on')->orderByDesc('id');
    }

    /** Published, and its date has arrived. */
    public function scopeLive($q): void
    {
        $q->where('is_published', true)->where(fn ($w) => $w->whereNull('published_on')->orWhereDate('published_on', '<=', today()));
    }
}
