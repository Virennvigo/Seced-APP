<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    protected $fillable = ['user_id', 'quiz_id', 'score', 'correct_count', 'wrong_count', 'passed', 'details'];
    protected $casts = ['passed' => 'boolean', 'details' => 'array'];
}