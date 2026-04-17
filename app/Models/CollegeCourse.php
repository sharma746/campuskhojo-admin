<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CollegeCourse extends Model
{
    use HasFactory;

    protected $table = 'college_course';

    protected $fillable = [
        'college_id',
        'course_name',
        'fees',
        'duration',
    ];

    public function college(): BelongsTo
    {
        return $this->belongsTo(College::class);
    }
}
