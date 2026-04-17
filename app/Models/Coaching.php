<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coaching extends Model
{
    use HasFactory;

    protected $table = 'coaching';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    protected $fillable = [
        'name',
        'slug',
        'phone',
        'email',
        'address',
        'city',
        'state',
        'course_name',
        'fees',
        'status',
        'description',
        'short_description',
        'meta_title',
        'meta_description',
        'image',
        'featured_image',
        'cover_image',
        'brochure',
        'lowest_fees',
        'highest_fees',
        'mode',
        'established_year',
        'website_url',
        'google_map_link',
        'is_featured',
        'sort_order',
        'avg_rating',
        'review_count',
        'is_verified',
    ];

    protected $casts = [
        'fees' => 'decimal:2',
        'lowest_fees' => 'decimal:2',
        'highest_fees' => 'decimal:2',
        'avg_rating' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_verified' => 'boolean',
        'established_year' => 'integer',
        'sort_order' => 'integer',
        'review_count' => 'integer',
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'coaching_category')->withTimestamps();
    }

    public function exams()
    {
        return $this->belongsToMany(Exam::class, 'coaching_exam')->withTimestamps();
    }
}
