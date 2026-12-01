<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string|null $name
 * @property float $price
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int $grocery_product_id
 * @property int $grocery_order_id
 * @property-read \App\Models\GroceryOrder|null $order
 * @property-read \App\Models\GroceryProduct|null $product
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceriesItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceriesItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceriesItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceriesItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceriesItem whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceriesItem whereGroceryOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceriesItem whereGroceryProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceriesItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceriesItem whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceriesItem wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceriesItem whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class GroceriesItem extends Model
{
    protected $fillable = [
        'grocery_product_id',
        'price',
        'grocery_order_id',
    ];
    protected $table = 'grocery_items';

    public function product(): BelongsTo
    {
        return $this->belongsTo(GroceryProduct::class, 'grocery_product_id', 'id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(GroceryOrder::class, 'grocery_order_id', 'id');
    }
}
