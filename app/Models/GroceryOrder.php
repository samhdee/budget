<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $ordered_at
 * @property string $order_number
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryOrder newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryOrder newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryOrder query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryOrder whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryOrder whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryOrder whereOrderNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryOrder whereOrderedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryOrder whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class GroceryOrder extends Model
{
    protected $fillable = [
        'order_number',
        'ordered_at',
    ];
    protected $table = 'grocery_orders';

    public static function getFirstDate(): GroceryOrder|null
    {
        return self::query()
            ->select('ordered_at')
            ->orderBy('ordered_at')
            ->first();
    }
}
