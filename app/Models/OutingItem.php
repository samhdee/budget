<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $name
 * @property string $occurred_at
 * @property int $going_out_id
 * @property int|null $transaction_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $description
 * @property-read \App\Models\Outing|null $going_out
 * @property-read \App\Models\Transaction|null $transaction
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutingItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutingItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutingItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutingItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutingItem whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutingItem whereGoingOutId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutingItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutingItem whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutingItem whereOccurredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutingItem whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutingItem whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class OutingItem extends Model
{
    protected $table = 'outings_items';

    public function going_out(): BelongsTo
    {
        return $this->belongsTo(Outing::class, 'outing_id', 'id');
    }

    public function transaction (): BelongsTo
    {
        return $this->belongsTo(Transaction::class, 'transaction_id', 'id');
    }

    public static function getList($filters = []): Collection
    {
        $query = self::query()
            ->select(['id', 'name'])
            ->with([
                'going_out:id,name,amount',
                'going_out.labels:id,appellation'
            ])
            ->get();

        return $query;
    }

    public static function getFirstDate(): ?OutingItem
    {
        return self::query()
            ->select('occurred_at')
            ->orderBy('occurred_at')
            ->first();
    }

    public static function getTotalAmount($filters = []): int
    {
        $query = self::query()
            ->select('id')
            ->withSum('going_out', 'amount');

        if (!empty($filters)) {
            $query = self::applyFilters($query, $filters);
        }

        $results = $query->first();

        if (empty($results)) {
            return 0;
        }

        dd($results);
        return $results->sum_amount;
    }

    private static function applyFilters($query, $filters)
    {

    }

    /**
     * @param int $id
     * @return OutingItem
     */
    public static function getOne(int $id): OutingItem
    {
        return self::query()
            ->select(['id', 'name', 'occurred_at', 'transaction_id'])
            ->with([
                'transaction:id,amount,beneficiary_id',
                'transaction.beneficiary:id,raw_name,pretty_name'
            ])
            ->where('id', $id)
            ->firstOrFail();
    }
}
