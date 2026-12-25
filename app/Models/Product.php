<?php

namespace App\Models;

use App\Models\Concerns\SiteRecord;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use SiteRecord;

    protected $guarded = ['id'];

    public const STATUSES = ['available' => 'Available', 'testing' => 'In testing', 'soon' => 'Coming soon'];

    public const DRAWINGS = ['portal' => 'Laptop with the portal', 'fees' => 'Laptop with fee payments', 'office' => 'Office computer with the portal', 'exam' => 'Computer with an exam', 'parent' => 'Phone: a child\'s page', 'teacher' => 'Phone: entering scores'];

    protected array $slugged = ['slug'];

    protected $casts = ['is_published' => 'boolean'];

    public function desktopSchools()
    {
        return $this->hasMany(School::class, 'desktop_product_id');
    }

    public function downloads()
    {
        return $this->hasMany(Download::class);
    }

    public function screenshots()
    {
        return $this->hasMany(Screenshot::class);
    }
}
