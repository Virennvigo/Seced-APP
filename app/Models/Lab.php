<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Lab extends Model
{
    protected $fillable = ['title', 'category', 'duration_minutes', 'level', 'target_host', 'summary', 'steps'];
    protected $casts = ['steps' => 'array'];
}