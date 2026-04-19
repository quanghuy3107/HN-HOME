<?php

namespace Src\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConversationModel extends Model
{
    protected $table = 'conversations';

    protected $fillable = [
        'landlord_id',
        'tenant_id',
        'last_message_at',
    ];

    public function messages(): HasMany
    {
        return $this->hasMany(MessageModel::class, 'conversation_id');
    }

    public function landlord(): BelongsTo
    {
        return $this->belongsTo(UserModel::class, 'landlord_id');
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(UserModel::class, 'tenant_id');
    }
}
