<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmailSend extends Model
{
    protected $fillable = ['email_step_id', 'lead_id', 'scheduled_at', 'sent_at', 'status', 'error', 'clicked_at', 'click_count'];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'sent_at' => 'datetime',
            'clicked_at' => 'datetime',
            'click_count' => 'integer',
        ];
    }

    public function step(): BelongsTo
    {
        return $this->belongsTo(EmailStep::class, 'email_step_id');
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }
}
