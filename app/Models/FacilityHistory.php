<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacilityHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'facility_id',
        'user_id',
        'action',
        'field_changed',
        'old_value',
        'new_value',
        'notes',
        'ip_address',
    ];

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getActionLabelAttribute(): string
    {
        return match($this->action) {
            'created' => 'Dibuat',
            'updated' => 'Diperbarui',
            'moved' => 'Dipindahkan',
            'condition_changed' => 'Kondisi Diubah',
            'maintenance' => 'Pemeliharaan',
            'disposed' => 'Dihapuskan',
            default => $this->action,
        };
    }

    public function getActionColorAttribute(): string
    {
        return match($this->action) {
            'created' => 'text-green-400',
            'updated' => 'text-blue-400',
            'moved' => 'text-purple-400',
            'condition_changed' => 'text-yellow-400',
            'maintenance' => 'text-orange-400',
            'disposed' => 'text-red-400',
            default => 'text-gray-400',
        };
    }
}
