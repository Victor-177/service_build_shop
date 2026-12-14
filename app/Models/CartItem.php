<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'service_id', 'material_id', 'quantity'];

    protected $casts = [
        'quantity' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function lineTotal(): float
    {
        $materialPrice = $this->material ? (float) $this->material->price_per_unit : 0;
        return ((float) $this->service->fixed_price + $materialPrice) * (float) $this->quantity;
    }

    public function getMaterialNameAttribute(): string
    {
        return $this->material ? $this->material->name : 'Без материала';
    }
}