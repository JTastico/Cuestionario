<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'program_id',
        'question_id',
        'user_id',
        'score',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}