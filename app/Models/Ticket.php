<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_number', 'user_id', 'service_id', 'subject', 'department',
        'priority', 'status', 'last_reply_at',
    ];

    protected function casts(): array
    {
        return ['last_reply_at' => 'datetime'];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function service() { return $this->belongsTo(Service::class); }
    public function replies() { return $this->hasMany(TicketReply::class)->orderBy('created_at'); }
}
