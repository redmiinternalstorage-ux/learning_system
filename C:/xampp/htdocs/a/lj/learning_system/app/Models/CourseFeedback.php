<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseFeedback extends Model
{
    protected $fillable = ['user_id', 'course_id', 'emoji_rating', 'comment'];

    // Emoji map for display
    public static array $emojis = [
        1 => ['emoji' => '😞', 'label' => 'Poor',      'color' => 'text-red-500',    'bg' => 'bg-red-50',    'border' => 'border-red-200'],
        2 => ['emoji' => '😕', 'label' => 'Fair',      'color' => 'text-orange-500', 'bg' => 'bg-orange-50', 'border' => 'border-orange-200'],
        3 => ['emoji' => '😐', 'label' => 'Okay',      'color' => 'text-yellow-500', 'bg' => 'bg-yellow-50', 'border' => 'border-yellow-200'],
        4 => ['emoji' => '😊', 'label' => 'Good',      'color' => 'text-lime-500',   'bg' => 'bg-lime-50',   'border' => 'border-lime-200'],
        5 => ['emoji' => '🤩', 'label' => 'Excellent',  'color' => 'text-emerald-500','bg' => 'bg-emerald-50','border' => 'border-emerald-200'],
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function getEmojiAttribute(): string
    {
        return self::$emojis[$this->emoji_rating]['emoji'] ?? '😐';
    }

    public function getLabelAttribute(): string
    {
        return self::$emojis[$this->emoji_rating]['label'] ?? 'Okay';
    }

    public function getColorAttribute(): string
    {
        return self::$emojis[$this->emoji_rating]['color'] ?? 'text-yellow-500';
    }
}
