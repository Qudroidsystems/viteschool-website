<?php

namespace App\Models;

use App\Models\Concerns\SiteRecord;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use SiteRecord;

    protected $guarded = ['id'];

    protected $casts = ['is_published' => 'boolean', 'is_highlighted' => 'boolean'];
}
