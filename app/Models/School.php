<?php

namespace App\Models;

use App\Models\Concerns\SiteRecord;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    use SiteRecord;

    protected $guarded = ['id'];

    protected array $slugged = ['slug'];

    protected $casts = ['is_published' => 'boolean', 'console_listed' => 'boolean'];

    protected $attributes = ['console_listed' => true];

    /** Shown here, and still on the console's list if it came from there. */
    public function scopeLive($q): void
    {
        $q->where('schools.is_published', true)->where('schools.console_listed', true);
    }

    protected static function booted(): void
    {
        static::creating(fn ($s) => $s->share_token ??= \Illuminate\Support\Str::random(32));
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function desktopProduct()
    {
        return $this->belongsTo(Product::class, 'desktop_product_id');
    }

    public function testimonials()
    {
        return $this->hasMany(Testimonial::class);
    }

    /** The phone field can hold several numbers, with commas between them. */
    public function phones(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->phone))));
    }

    public function shareUrl(): string
    {
        return route('share', $this->share_token);
    }

    public function initials(): string
    {
        $words = preg_split('/\s+/', trim($this->name));

        return mb_strtoupper(mb_substr($words[0], 0, 1).mb_substr($words[1] ?? '', 0, 1));
    }
}
