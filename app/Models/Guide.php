<?php

namespace App\Models;

use App\Models\Concerns\SiteRecord;
use Illuminate\Database\Eloquent\Model;

/** A how-to in the help centre. */
class Guide extends Model
{
    use SiteRecord;

    protected $guarded = ['id'];

    protected array $slugged = ['slug'];

    protected $casts = ['audiences' => 'array', 'is_published' => 'boolean'];
}
