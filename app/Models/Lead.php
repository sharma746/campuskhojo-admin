<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    use HasFactory;

    protected $table = 'lead';

    public const STATUS_NEW = 'new';
    public const STATUS_CONTACTED = 'contacted';
    public const STATUS_QUALIFIED = 'qualified';
    public const STATUS_CLOSED = 'closed';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'city',
        'state',
        'course_interest',
        'source',
        'page_source',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'status',
        'message',
        'assigned_to',
        'notes',
        'coaching_id',
        'college_id',
        'school_id',
        'exam_id',
        'category_id',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function coaching(): BelongsTo
    {
        return $this->belongsTo(Coaching::class);
    }

    public function college(): BelongsTo
    {
        return $this->belongsTo(College::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
