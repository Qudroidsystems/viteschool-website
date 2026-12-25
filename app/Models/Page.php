<?php

namespace App\Models;

use App\Models\Concerns\SiteRecord;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use SiteRecord;

    protected $guarded = ['id'];

    protected array $slugged = ['slug'];

    protected $casts = ['is_published' => 'boolean'];

    public function scopeSorted($q): void
    {
        $q->orderBy('title');
    }
}
