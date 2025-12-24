<?php

namespace App\Models;

use App\Enums\FacilityCondition;
use App\Services\BarcodeService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Facility extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'asset_code',
        'barcode',
        'qr_code',
        'code_type',
        'category_id',
        'location_id',
        'condition',
        'acquisition_date',
        'acquisition_cost',
        'brand',
        'model',
        'serial_number',
        'description',
        'image',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'condition' => FacilityCondition::class,
        'acquisition_date' => 'date',
        'acquisition_cost' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (Facility $facility) {
            if (empty($facility->qr_code)) {
                $facility->qr_code = app(BarcodeService::class)->generateFacilityCode($facility->category);
            }

            if (empty($facility->asset_code)) {
                $facility->asset_code = $facility->qr_code;
            }

            if (!empty($facility->barcode)) {
                $facility->code_type = 'manufacturer';
            }

            $facility->created_by = auth()->id();
        });

        static::updating(function (Facility $facility) {
            $facility->updated_by = auth()->id();
        });
    }

    public function getPrimaryCodeAttribute(): string
    {
        return $this->code_type === 'manufacturer' && $this->barcode
            ? $this->barcode
            : $this->qr_code;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(FacilityHistory::class)->latest();
    }

    public function scopeNeedsAttention($query)
    {
        return $query->whereIn('condition', [
            FacilityCondition::Poor,
            FacilityCondition::Damaged,
        ]);
    }

    public function scopeByCode($query, string $code)
    {
        return $query->where('qr_code', $code)
            ->orWhere('barcode', $code);
    }

    public function scopeActive($query)
    {
        return $query->where('condition', '!=', FacilityCondition::Disposed);
    }
}
