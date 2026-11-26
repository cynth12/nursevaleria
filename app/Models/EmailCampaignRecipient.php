<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmailCampaignRecipient extends Model
{
    protected $fillable = [
        'campaign_id',
        'subscription_id',
        'email',
        'name',
        'status',
        'sent_at',
        'delivered_at',
        'provider_message_id',
        'error_message',
    ];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(EmailCampaign::class, 'campaign_id');
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(EmailSubscription::class, 'subscription_id');
    }
}
