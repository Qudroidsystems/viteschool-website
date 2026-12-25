<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    public const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'demo' => 'Demo booked', 'won' => 'Signed up', 'lost' => 'Not now'];

    protected $guarded = ['id'];
}
