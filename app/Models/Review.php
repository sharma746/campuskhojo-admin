<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    protected $table = 'review';

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'student_name',
        'student_email',
        'student_phone',
        'rating',
        'review',
        'status',
        'coaching_id',
        'college_id',
        'school_id',
        'title',
        'approved_at',
        'is_featured',
        'source',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'is_featured' => 'boolean',
        'rating' => 'integer',
    ];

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

    public function linkedType(): string
    {
        if ($this->coaching_id) return 'Coaching';
        if ($this->college_id) return 'College';
        if ($this->school_id) return 'School';
        return 'Unlinked';
    }

    public function linkedName(): string
    {
        if ($this->coaching_id && $this->coaching) return $this->coaching->name;
        if ($this->college_id && $this->college) return $this->college->name;
        if ($this->school_id && $this->school) return $this->school->name;
        return 'Not linked';
    }
}
