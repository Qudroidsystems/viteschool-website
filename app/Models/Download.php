<?php

namespace App\Models;

use App\Models\Concerns\SiteRecord;
use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    use SiteRecord;

    protected $guarded = ['id'];

    public const PLATFORMS = [
        'android' => 'Android', 'ios' => 'iPhone and iPad', 'windows' => 'Windows', 'mac' => 'Mac', 'web' => 'Web browser',
    ];

    protected $casts = ['is_published' => 'boolean'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function platformName(): string
    {
        return self::PLATFORMS[$this->platform] ?? $this->platform;
    }

    public function size(): ?string
    {
        return $this->file_size ? number_format($this->file_size / 1048576, 1).' MB' : null;
    }
}
