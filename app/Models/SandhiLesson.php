<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SandhiLesson extends Model
{
    protected $table = 'sandhi_lessons';

    protected $fillable = ['lesson_title', 'topic_name', 'taught_on', 'homework', 'level', 'ready', 'note'];

    protected $casts = ['taught_on' => 'date', 'ready' => 'boolean'];
}
