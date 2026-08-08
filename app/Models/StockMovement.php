<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'type',
        'quantity',
        'old_quantity',
        'new_quantity',
        'notes',
        'reference',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relations
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accesseurs
    public function getTypeLabelAttribute()
    {
        $labels = [
            'add' => 'Ajout',
            'remove' => 'Retrait',
            'adjust' => 'Ajustement',
            'initial' => 'Initial',
            'sale' => 'Vente',
            'return' => 'Retour',
            'transfer' => 'Transfert',
        ];
        return $labels[$this->type] ?? $this->type;
    }

    public function getTypeColorAttribute()
    {
        $colors = [
            'add' => 'success',
            'remove' => 'danger',
            'adjust' => 'warning',
            'initial' => 'info',
            'sale' => 'primary',
            'return' => 'secondary',
            'transfer' => 'info',
        ];
        return $colors[$this->type] ?? 'secondary';
    }

    public function getTypeIconAttribute()
    {
        $icons = [
            'add' => 'fa-plus-circle',
            'remove' => 'fa-minus-circle',
            'adjust' => 'fa-edit',
            'initial' => 'fa-plus',
            'sale' => 'fa-shopping-cart',
            'return' => 'fa-undo',
            'transfer' => 'fa-exchange-alt',
        ];
        return $icons[$this->type] ?? 'fa-circle';
    }

    // Scopes
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeByDateRange($query, $start, $end)
    {
        return $query->whereBetween('created_at', [$start, $end]);
    }
}
