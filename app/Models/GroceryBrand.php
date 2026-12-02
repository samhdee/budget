<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string|null $pretty_name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int $grocery_provider_id
 * @property-read Collection<int, \App\Models\GroceryProduct> $products
 * @property-read int|null $products_count
 * @property-read \App\Models\GroceryProvider|null $provider
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryBrand newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryBrand newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryBrand query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryBrand whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryBrand whereGroceryProviderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryBrand whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryBrand whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryBrand wherePrettyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryBrand whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class GroceryBrand extends Model
{
    protected $fillable = [
        'name',
        'grocery_provider_id',
    ];
    protected $table = 'grocery_brands';

    public function provider(): BelongsTo
    {
        return $this->belongsTo(GroceryProvider::class, 'grocery_provider_id', 'id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(GroceryProduct::class, 'grocery_brand_id', 'id');
    }

    public static function getDropdownList(): Collection
    {
        return self::query()
            ->select(['id', 'name'])
            ->orderBy('name')
            ->get();
    }
}
