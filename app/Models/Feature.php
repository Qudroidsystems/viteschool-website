<?php

namespace App\Models;

use App\Models\Concerns\SiteRecord;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    use SiteRecord;

    protected $guarded = ['id'];

    public const AUDIENCES = [
        'management' => 'Management', 'teachers' => 'Teachers', 'bursars' => 'Bursars', 'parents' => 'Parents', 'students' => 'Students',
    ];

    protected $casts = ['is_published' => 'boolean', 'is_new' => 'boolean', 'audiences' => 'array'];

    public function group()
    {
        return $this->belongsTo(FeatureGroup::class, 'feature_group_id');
    }
}
