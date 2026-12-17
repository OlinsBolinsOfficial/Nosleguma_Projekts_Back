<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Track extends Model
{
    protected $fillable = ['title', 'artist', 'description', 'cover_path', 'audio_path'];
}
