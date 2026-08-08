<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Attributes that are mass assignable.
     */
    protected $fillable = [
        'category_id',
        'supplier_id',
        'sku',
        'barcode',
        'name',
        'slug',
        'short_description',
        'description',
        'specifications',
        'purchase_price',
        'selling_price',
        'wholesale_price',
        'promo_price',
        'promo_start_date',
        'promo_end_date',
        'stock_quantity',
        'reserved_stock',
        'min_stock_threshold',
        'max_stock_threshold',
        'unit',
        'brand',
        'model',
        'image',
        'images',
        'is_active',
        'is_featured',
        'is_best_seller',
        'is_new',
        'is_on_sale',
        'sale_discount_percentage',
        'views_count',
        'sales_count',
        'average_rating',
        'reviews_count',
        'warranty_months',
        'seo_meta',
    ];

    /**
     * Casts for attributes
     */
    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_best_seller' => 'boolean',
        'is_new' => 'boolean',
        'is_on_sale' => 'boolean',
        'images' => 'array',
        'specifications' => 'array',
        'seo_meta' => 'array',
        'promo_start_date' => 'datetime',
        'promo_end_date' => 'datetime',
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'wholesale_price' => 'decimal:2',
        'promo_price' => 'decimal:2',
        'sale_discount_percentage' => 'decimal:2',
        'average_rating' => 'decimal:2',
        'stock_quantity' => 'integer',
        'reserved_stock' => 'integer',
        'min_stock_threshold' => 'integer',
        'max_stock_threshold' => 'integer',
        'warranty_months' => 'integer',
        'views_count' => 'integer',
        'sales_count' => 'integer',
        'reviews_count' => 'integer',
    ];

    /**
     * Hidden attributes for serialization
     */
    protected $hidden = [
        'deleted_at',
    ];

    // ============================================================
    // RELATIONS
    // ============================================================

    /**
     * Relation avec la catégorie
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relation avec le fournisseur
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Relation avec les items de commande
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Relation avec les mouvements de stock
     */
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Relation avec les avis
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Relation avec les listes de souhaits
     */
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * Relation avec les commandes via les items
     */
    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items')
            ->withPivot('quantity', 'unit_price', 'discount', 'total')
            ->withTimestamps();
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    /**
     * Obtenir le prix final (avec promotion)
     */
    public function getFinalPriceAttribute()
    {
        if ($this->is_on_sale && $this->sale_discount_percentage) {
            return $this->selling_price * (1 - $this->sale_discount_percentage / 100);
        }
        return $this->selling_price;
    }

    /**
     * Obtenir le statut du stock
     */
    public function getStockStatusAttribute()
    {
        if ($this->stock_quantity <= 0) {
            return 'out_of_stock';
        } elseif ($this->stock_quantity <= $this->min_stock_threshold) {
            return 'low_stock';
        }
        return 'in_stock';
    }

    /**
     * Obtenir le libellé du statut de stock
     */
    public function getStockStatusLabelAttribute()
    {
        $labels = [
            'in_stock' => 'En stock',
            'low_stock' => 'Stock faible',
            'out_of_stock' => 'Rupture',
        ];
        return $labels[$this->stock_status] ?? $this->stock_status;
    }

    /**
     * Obtenir le stock disponible (stock - réservé)
     */
    public function getAvailableStockAttribute()
    {
        return $this->stock_quantity - ($this->reserved_stock ?? 0);
    }

    /**
     * Obtenir le nom complet du produit
     */
    public function getFullNameAttribute()
    {
        return $this->name . ' (' . $this->sku . ')';
    }

    /**
     * Obtenir le pourcentage de remise
     */
    public function getDiscountPercentageAttribute()
    {
        if ($this->is_on_sale && $this->sale_discount_percentage) {
            return $this->sale_discount_percentage;
        }
        return 0;
    }

    // ============================================================
    // ACCESSORS POUR LES IMAGES
    // ============================================================

    /**
     * Obtenir l'URL complète de l'image principale
     */
    public function getImageUrlAttribute()
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return asset('storage/' . $this->image);
        }
        return asset('images/no-image.png');
    }

    /**
     * Obtenir l'URL du thumbnail (pour les listes)
     */
    public function getThumbnailUrlAttribute()
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return asset('storage/' . $this->image);
        }
        return asset('images/no-image.png');
    }

    /**
     * Obtenir l'URL pour l'administration
     */
    public function getAdminImageUrlAttribute()
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return asset('storage/' . $this->image);
        }
        return asset('images/no-image.png');
    }

    /**
     * Obtenir toutes les images du produit
     */
    public function getImagesUrlsAttribute()
    {
        $urls = [];

        // Image principale
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            $urls[] = asset('storage/' . $this->image);
        }

        // Images supplémentaires
        if ($this->images && is_array($this->images)) {
            foreach ($this->images as $image) {
                if (Storage::disk('public')->exists($image)) {
                    $urls[] = asset('storage/' . $image);
                }
            }
        }

        // Si aucune image, ajouter une image par défaut
        if (empty($urls)) {
            $urls[] = asset('images/no-image.png');
        }

        return $urls;
    }

    /**
     * Vérifier si le produit a une image
     */
    public function hasImage()
    {
        return !empty($this->image) && Storage::disk('public')->exists($this->image);
    }

    /**
     * Vérifier si le produit a des images supplémentaires
     */
    public function hasAdditionalImages()
    {
        return !empty($this->images) && is_array($this->images) && count($this->images) > 0;
    }

    // ============================================================
    // MUTATORS POUR LES IMAGES
    // ============================================================

    /**
     * Définir l'image principale
     */
    public function setImageAttribute($value)
    {
        // Si une nouvelle image est uploadée, supprimer l'ancienne
        if ($this->image && $value && $this->image !== $value) {
            Storage::disk('public')->delete($this->image);
        }
        $this->attributes['image'] = $value;
    }

    /**
     * Définir les images supplémentaires
     */
    public function setImagesAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['images'] = json_encode($value);
        } else {
            $this->attributes['images'] = $value;
        }
    }

    /**
     * Définir le slug automatiquement
     */
    public function setSlugAttribute($value)
    {
        if (empty($value)) {
            $value = Str::slug($this->name);
        }
        $this->attributes['slug'] = $value;
    }

    // ============================================================
    // MÉTHODES UTILITAIRES
    // ============================================================

    /**
     * Vérifier si le produit peut être supprimé
     */
    public function canBeDeleted()
    {
        // Vérifier si le produit a des commandes
        return $this->orderItems()->count() === 0;
    }

    /**
     * Supprimer l'image principale
     */
    public function deleteImage()
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            Storage::disk('public')->delete($this->image);
            $this->update(['image' => null]);
            return true;
        }
        return false;
    }

    /**
     * Supprimer toutes les images du produit
     */
    public function deleteAllImages()
    {
        $deleted = false;

        // Supprimer l'image principale
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            Storage::disk('public')->delete($this->image);
            $deleted = true;
        }

        // Supprimer les images supplémentaires
        if ($this->images && is_array($this->images)) {
            foreach ($this->images as $image) {
                if (Storage::disk('public')->exists($image)) {
                    Storage::disk('public')->delete($image);
                    $deleted = true;
                }
            }
        }

        if ($deleted) {
            $this->update(['image' => null, 'images' => null]);
        }

        return $deleted;
    }

    /**
     * Ajouter une image supplémentaire
     */
    public function addAdditionalImage($imagePath)
    {
        $images = $this->images ?? [];
        $images[] = $imagePath;
        $this->images = $images;
        $this->save();
        return $this;
    }

    /**
     * Supprimer une image supplémentaire
     */
    public function removeAdditionalImage($index)
    {
        $images = $this->images ?? [];
        if (isset($images[$index])) {
            // Supprimer le fichier
            if (Storage::disk('public')->exists($images[$index])) {
                Storage::disk('public')->delete($images[$index]);
            }
            // Supprimer de la liste
            unset($images[$index]);
            $this->images = array_values($images);
            $this->save();
            return true;
        }
        return false;
    }

    /**
     * Mettre à jour le stock
     */
    public function updateStock($quantity, $type = 'adjustment', $notes = null)
    {
        $oldQuantity = $this->stock_quantity;
        $newQuantity = $oldQuantity + $quantity;

        if ($newQuantity < 0) {
            throw new \Exception('Stock insuffisant');
        }

        $this->stock_quantity = $newQuantity;
        $this->save();

        // Log du mouvement
        $this->stockMovements()->create([
            'type' => $type,
            'quantity' => $quantity,
            'old_quantity' => $oldQuantity,
            'new_quantity' => $newQuantity,
            'notes' => $notes,
            'user_id' => Auth::id() ?? 1,
            'reference' => 'STK-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
        ]);

        return $this;
    }

    /**
     * Incrémenter les vues
     */
    public function incrementViews()
    {
        $this->increment('views_count', 1);
        return $this;
    }

    /**
     * Incrémenter les ventes
     */
    public function incrementSales($quantity = 1)
    {
        $this->increment('sales_count', $quantity);
        return $this;
    }

    /**
     * Ajouter un avis
     */
    public function addReview($data)
    {
        $review = $this->reviews()->create($data);
        $this->updateAverageRating();
        return $review;
    }

    /**
     * Mettre à jour la note moyenne
     */
    public function updateAverageRating()
    {
        $average = $this->reviews()->where('is_approved', true)->avg('rating') ?? 0;
        $count = $this->reviews()->where('is_approved', true)->count();

        $this->average_rating = round($average, 2);
        $this->reviews_count = $count;
        $this->save();

        return $this;
    }

    /**
     * Obtenir les produits similaires
     */
    public function getSimilarProducts($limit = 6)
    {
        return self::where('category_id', $this->category_id)
            ->where('id', '!=', $this->id)
            ->where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->limit($limit)
            ->get();
    }

    // ============================================================
    // SCOPES
    // ============================================================

    /**
     * Scope pour les produits en stock
     */
    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0);
    }

    /**
     * Scope pour les produits en stock faible
     */
    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock_quantity', '<=', 'min_stock_threshold')
            ->where('stock_quantity', '>', 0);
    }

    /**
     * Scope pour les produits en rupture
     */
    public function scopeOutOfStock($query)
    {
        return $query->where('stock_quantity', '<=', 0);
    }

    /**
     * Scope pour les produits actifs
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope pour les produits en vedette
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)
            ->where('is_active', true);
    }

    /**
     * Scope pour les meilleures ventes
     */
    public function scopeBestSellers($query)
    {
        return $query->where('is_best_seller', true)
            ->where('is_active', true)
            ->orderBy('sales_count', 'desc');
    }

    /**
     * Scope pour les nouveaux produits
     */
    public function scopeNewProducts($query)
    {
        return $query->where('is_new', true)
            ->where('is_active', true)
            ->orderBy('created_at', 'desc');
    }

    /**
     * Scope pour la recherche
     */
    public function scopeSearch($query, $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'LIKE', "%{$term}%")
                ->orWhere('description', 'LIKE', "%{$term}%")
                ->orWhere('sku', 'LIKE', "%{$term}%")
                ->orWhere('brand', 'LIKE', "%{$term}%")
                ->orWhere('barcode', 'LIKE', "%{$term}%");
        });
    }

    // ============================================================
    // BOOT
    // ============================================================

    protected static function boot()
    {
        parent::boot();

        // Création automatique du slug et du SKU
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
                $originalSlug = $product->slug;
                $count = 1;
                while (self::where('slug', $product->slug)->exists()) {
                    $product->slug = $originalSlug . '-' . $count++;
                }
            }

            if (empty($product->sku)) {
                $product->sku = 'SKU-' . strtoupper(Str::random(10));
                while (self::where('sku', $product->sku)->exists()) {
                    $product->sku = 'SKU-' . strtoupper(Str::random(10));
                }
            }
        });

        // Mise à jour automatique du slug
        static::updating(function ($product) {
            if ($product->isDirty('name')) {
                $product->slug = Str::slug($product->name);
                $originalSlug = $product->slug;
                $count = 1;
                while (self::where('slug', $product->slug)
                    ->where('id', '!=', $product->id)
                    ->exists()
                ) {
                    $product->slug = $originalSlug . '-' . $count++;
                }
            }
        });

        // Supprimer les images lors de la suppression du produit
        static::deleting(function ($product) {
            if (!$product->canBeDeleted()) {
                throw new \Exception('Impossible de supprimer un produit qui a des commandes');
            }
            // Supprimer toutes les images
            $product->deleteAllImages();
        });
    }
}
