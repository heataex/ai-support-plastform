<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Conversation extends Model
{
    public const DELETED_AT = 'archived_at';

    public const STATUSES = [
        'open' => 'Đang mở',
        'pending' => 'Chờ phản hồi',
        'resolved' => 'Đã giải quyết',
        'closed' => 'Đã đóng',
    ];

    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'website_id',
        'visitor_id',
        'customer_id',
        'assigned_to',
        'title',
        'status',
        'priority',
        'ai_enabled',
        'last_message',
        'last_message_at',
    ];

    protected function casts(): array
    {
        return [
            'ai_enabled' => 'boolean',
            'last_message_at' => 'datetime',
        ];
    }

    public function visitor(): BelongsTo
    {
        return $this->belongsTo(Visitor::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function website(): BelongsTo
    {
        return $this->belongsTo(Website::class);
    }

    public function assignedStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }
}
