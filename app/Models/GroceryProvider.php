<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * @property int $id
 * @property string|null $name
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProvider newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProvider newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProvider query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProvider whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProvider whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProvider whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProvider whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryProvider whereUpdatedAt($value)
 * @mixin Eloquent
 */
class GroceryProvider extends Model
{
    protected $table = 'grocery_provider';

    protected $fillable = [
        'name',
    ];

    public static function getDropdownList(): Collection
    {
        return self::query()
            ->select(['id', 'name'])
            ->orderBy('name')
            ->get();
    }
}
