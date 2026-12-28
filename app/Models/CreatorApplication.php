<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreatorApplication extends Model
{
    protected $fillable = [
        'name', 'email', 'discord_tag', 'platform', 'channel_url',
        'followers_count', 'avg_views', 'content_type', 'pitch', 'status',
    ];
}
