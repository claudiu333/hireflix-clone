<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'interview_id',
        'question_text',
        'order',
        'time_limit',
    ];

    // Relationships
    public function interview()
    {
        return $this->belongsTo(Interview::class);
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    // Helper methods
    public function getTimeLimitFormattedAttribute()
    {
        $minutes = floor($this->time_limit / 60);
        $seconds = $this->time_limit % 60;
        return sprintf('%02d:%02d', $minutes, $seconds);
    }
}
