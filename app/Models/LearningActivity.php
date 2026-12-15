<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class LearningActivity extends Model
{
    protected $fillable = ['user_id', 'title', 'category', 'activity_type', 'badge_text', 'meta_text'];
}