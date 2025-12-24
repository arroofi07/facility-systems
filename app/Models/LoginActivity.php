<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;

class LoginActivity extends Model
{
    public const ACTION_LOGIN = 'login';
    public const ACTION_LOGOUT = 'logout';
    public const ACTION_FAILED = 'failed';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'user_agent',
        'action',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function log(int $userId, string $action, Request $request): self
    {
        return self::create([
            'user_id' => $userId,
            'user_agent' => $request->userAgent() ?? 'Unknown',
            'action' => $action,
            'created_at' => now(),
        ]);
    }

    public function getActionLabelAttribute(): string
    {
        return match ($this->action) {
            self::ACTION_LOGIN => 'Login',
            self::ACTION_LOGOUT => 'Logout',
            self::ACTION_FAILED => 'Failed',
            default => ucfirst($this->action),
        };
    }

    public function getActionColorAttribute(): string
    {
        return match ($this->action) {
            self::ACTION_LOGIN => 'green',
            self::ACTION_LOGOUT => 'blue',
            self::ACTION_FAILED => 'red',
            default => 'gray',
        };
    }
}
