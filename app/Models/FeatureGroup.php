<?php

namespace App\Models;

use App\Models\Concerns\SiteRecord;
use Illuminate\Database\Eloquent\Model;

class FeatureGroup extends Model
{
    use SiteRecord;

    protected $guarded = ['id'];

    protected array $slugged = ['slug'];

    protected $casts = ['is_published' => 'boolean'];

    public function features()
    {
        return $this->hasMany(Feature::class);
    }
}
