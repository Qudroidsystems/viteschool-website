<?php

namespace App\Models;

use App\Models\Concerns\SiteRecord;
use Illuminate\Database\Eloquent\Model;

class Screenshot extends Model
{
    use SiteRecord;

    protected $guarded = ['id'];

    protected $casts = ['is_published' => 'boolean'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
