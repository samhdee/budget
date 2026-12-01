<?php

namespace App\Models;

use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string|null $name
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int $grocery_category_id
 * @property int $grocery_provider_id
 * @property string|null $pretty_name
 * @property int|null $grocery_product_id
 * @property int|null $grocery_brand_id
 * @property-read \App\Models\GroceryCategory|null $category
 * @property-read Collection<int, \App\Models\GroceriesItem> $items
 * @property-read int|null $items_count
 * @property-read \App\Models\GroceryProvider|null $provider
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProduct newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProduct newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProduct query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProduct whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProduct whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProduct whereGroceryBrandId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProduct whereGroceryCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProduct whereGroceryProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProduct whereGroceryProviderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProduct whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProduct whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProduct wherePrettyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProduct whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class GroceryProduct extends Model
{
    protected $fillable = [
        'name',
        'grocery_provider_id',
        'grocery_category_id',
        'grocery_brand_id',
        'pretty_name',
    ];
    protected $table = 'grocery_products';

    public function category(): BelongsTo
    {
        return $this->belongsTo(GroceryCategory::class, 'grocery_category_id', 'id');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(GroceryBrand::class, 'grocery_brand_id', 'id');
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(GroceryProvider::class, 'grocery_provider_id', 'id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(GroceriesItem::class, 'grocery_product_id', 'id');
    }

    public static function getList($filters, $sort = null): Collection
    {
        $query = self::query()
            ->select(['id', 'name', 'pretty_name', 'grocery_category_id', 'grocery_provider_id', 'grocery_brand_id', 'description'])
            ->with([
                'items:id,price,grocery_product_id,grocery_order_id',
                'category:id,name,pretty_name',
                'brand:id,name',
                'provider:id,name',
            ])
            ->withSum('items', 'price');

        $query = self::applyFilters($query, $filters);

        if (!empty($sort)) {
            $query->orderBy($sort['column'], $sort['direction']);
        } else {
            $query->orderBy('pretty_name');
        }

        return $query->get();
    }

    public static function getTotalPrice($filters): int
    {
        $query = self::query()
            ->select('id')
            ->with('items:id,price,grocery_product_id,grocery_order_id');

        if (!empty($filters)) {
            $query = self::applyFilters($query, $filters);
        }

        $results = $query->get();
        $sum_price = 0;

        foreach ($results as $result) {
            $sum_price += $result->items->sum('price');
        }

        return $sum_price;
    }

    private static function applyFilters(Builder $query, $filters): Builder
    {
        if (!empty($filters['month'])) {
            $query->whereHas('items.order', function (Builder $query) use ($filters) {
                $query->whereDate('ordered_at', '>=', $filters['month']->startOfMonth())
                    ->whereDate('ordered_at', '<=', $filters['month']->endOfMonth());
            });
        }
        if (!empty($filters['provider_id'])) {
            $query->where('grocery_provider_id', $filters['provider_id']);
        }

        if (!empty($filters['category_id'])) {
            $query->where('grocery_category_id', $filters['category_id']);
        }

        if (!empty($filters['brand_id'])) {
            $query->where('grocery_brand_id', $filters['brand_id']);
        }

        if (!empty($filters['product_name'])) {
            $query->where(function (Builder $query) use ($filters) {
                $query->orWhereLike('name', "%{$filters['product_name']}%")
                    ->orWhereLike('pretty_name', "%{$filters['product_name']}%");
            });
        }

        return $query;
    }

    public static function getOne($id): GroceryProduct
    {
        return self::query()
            ->select(['id', 'name', 'pretty_name', 'grocery_category_id', 'description'])
            ->where('id', $id)
            ->first();
    }
}
