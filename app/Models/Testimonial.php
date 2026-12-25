<?php

namespace App\Models;

use App\Models\Concerns\SiteRecord;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use SiteRecord;

    protected $guarded = ['id'];

    protected $casts = ['is_published' => 'boolean', 'is_featured' => 'boolean', 'from_school' => 'boolean', 'consented_at' => 'datetime'];

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
