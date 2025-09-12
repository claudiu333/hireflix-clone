<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'interview_id',
        'question_id',
        'candidate_id',
        'candidate_name',
        'candidate_email',
        'video_path',
        'duration',
        'status',
    ];

    // Relationships
    public function interview()
    {
        return $this->belongsTo(Interview::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function candidate()
    {
        return $this->belongsTo(User::class, 'candidate_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Helper methods
    public function getDurationFormattedAttribute()
    {
        if (!$this->duration) return 'N/A';
        $minutes = floor($this->duration / 60);
        $seconds = $this->duration % 60;
        return sprintf('%02d:%02d', $minutes, $seconds);
    }

    public function getAverageScoreAttribute()
    {
        return $this->reviews()->avg('score') ?? 0;
    }

    public function isReviewed()
    {
        return $this->status === 'reviewed';
    }

    public function isGuestSubmission()
    {
        return $this->candidate_id === null;
    }

    public function getCandidateDisplayNameAttribute()
    {
        if ($this->candidate_id) {
            return $this->candidate->name;
        }
        return $this->candidate_name ?? 'Guest';
    }

    public function getCandidateDisplayEmailAttribute()
    {
        if ($this->candidate_id) {
            return $this->candidate->email;
        }
        return $this->candidate_email ?? 'N/A';
    }
}
