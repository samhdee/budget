<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int $id
 * @property string $name
 * @property float $amount
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $description
 * @property-read Collection<int, \App\Models\Label> $labels
 * @property-read int|null $labels_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outing newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outing newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outing query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outing whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outing whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outing whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outing whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outing whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Outing whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Outing extends Model
{
    protected $fillable = [
        'name',
        'amount',
        'description',
    ];
    protected $table = 'outings';

    public function labels(): BelongsToMany
    {
        return $this->belongsToMany(
            Label::class,
            'outings_labels',
            'outing_id',
            'label_id'
        );
    }

    public static function getList($filters = []): Collection
    {
        $query = self::query()
            ->select(['id', 'amount', 'name'])
            ->orderBy('name')
            ->get();

        return $query;
    }

    /**
     * @param int $id
     * @return Outing
     */
    public static function getOne(int $id): Outing
    {
        return self::query()
            ->select(['id', 'name', 'amount'])
            ->with([
                'labels:id,appellation',
            ])
            ->where('id', $id)
            ->firstOrFail();
    }
}
