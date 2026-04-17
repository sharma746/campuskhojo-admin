<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    use HasFactory;

    protected $table = 'school';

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
        'board',
        'medium',
        'school_type',
        'status',
        'description',
    ];
}
