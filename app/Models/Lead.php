<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    public const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'demo' => 'Demo booked', 'won' => 'Signed up', 'lost' => 'Not now'];

    protected $guarded = ['id'];

    public function scopeSearch($query, ?string $q, ?string $status): void
    {
        $q = trim((string) $q);
        $query->latest()
            ->when(isset(self::STATUSES[$status]), fn ($w) => $w->where('status', $status))
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('name', 'like', "%$q%")->orWhere('school', 'like', "%$q%")->orWhere('phone', 'like', "%$q%")->orWhere('email', 'like', "%$q%")));
    }
}
