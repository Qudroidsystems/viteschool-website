<?php

namespace App\Models;

use App\Models\Concerns\SiteRecord;
use Illuminate\Database\Eloquent\Model;

/** Someone shown on the About page. */
class TeamMember extends Model
{
    use SiteRecord;

    protected $guarded = ['id'];

    protected $casts = ['is_published' => 'boolean'];
}
