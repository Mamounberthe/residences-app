<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $table = 'notifications';

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'read_at',
        'data',
        'status',
        'priority',
        'action_url'
    ];

    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => 'unread',
        'priority' => 'normal',
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }

    public function scopeRead(Builder $query): Builder
    {
        return $query->whereNotNull('read_at');
    }

    public function scopeByUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeHighPriority(Builder $query): Builder
    {
        return $query->where('priority', 'high');
    }

    public function scopeRecent(Builder $query, int $days = 7): Builder
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Attributs calculés
    public function getIsReadAttribute(): bool
    {
        return !is_null($this->read_at);
    }

    public function getIsUnreadAttribute(): bool
    {
        return is_null($this->read_at);
    }

    public function getIsHighPriorityAttribute(): bool
    {
        return $this->priority === 'high';
    }

    // Méthodes d'état
    public function markAsRead(): bool
    {
        return $this->update(['read_at' => now()]);
    }

    public function markAsUnread(): bool
    {
        return $this->update(['read_at' => null]);
    }

    public function markAsHighPriority(): bool
    {
        return $this->update(['priority' => 'high']);
    }

    public function markAsNormalPriority(): bool
    {
        return $this->update(['priority' => 'normal']);
    }

    // Méthode statique pour créer des notifications
    public static function createNotification(array $data): self
    {
        return self::create(array_merge([
            'status' => 'unread',
            'priority' => 'normal',
        ], $data));
    }

    // Méthode pour obtenir des notifications pour un utilisateur
    public static function getForUser(int $userId, int $limit = 10)
    {
        return self::byUser($userId)
            ->unread()
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    // Méthode pour marquer toutes les notifications comme lues
    public static function markAllAsReadForUser(int $userId): int
    {
        return self::byUser($userId)
            ->unread()
            ->update(['read_at' => now()]);
    }
}
