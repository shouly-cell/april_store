<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    public $timestamps = false;
    protected $fillable = ['user_id', 'session_id', 'event_name', 'properties'];
    protected $casts = ['properties' => 'array'];
}
