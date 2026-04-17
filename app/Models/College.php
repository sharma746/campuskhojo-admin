<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class College extends Model
{
    use HasFactory;

    protected $table = 'college';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    protected $fillable = [
        'name',
        'slug',
        'image',
        'logo',
        'email',
        'phone',
        'website',
        'address',
        'city',
        'state',
        'status',
        'description',
    ];

    public function courses(): HasMany
    {
        return $this->hasMany(CollegeCourse::class);
    }
}
