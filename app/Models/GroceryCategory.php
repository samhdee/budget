<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string|null $name
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int $grocery_provider_id
 * @property string|null $pretty_name
 * @property-read \App\Models\GroceryProvider|null $provider
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryCategory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryCategory whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryCategory whereGroceryProviderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryCategory whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryCategory wherePrettyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroceryCategory whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class GroceryCategory extends Model
{
    protected $table = 'grocery_categories';

    protected $fillable = [
        'name',
        'grocery_provider_id',
        'pretty_name',
    ];

    public function provider(): BelongsTo
    {
        return $this->belongsTo(GroceryProvider::class);
    }

    public static function getDropdownList(): Collection
    {
        return self::query()
            ->select(['id', 'name', 'pretty_name'])
            ->orderBy('name')
            ->get();
    }

    public static function getOne($id): GroceryCategory
    {
        return self::query()
            ->select(['id', 'name', 'pretty_name'])
            ->where('id', $id)
            ->orderBy('pretty_name')
            ->first();
    }
}
