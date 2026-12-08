<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int $id
 * @property string $occurred_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $description
 * @property-read Collection<int, \App\Models\Outing> $outings
 * @property-read int|null $outings_count
 * @property-read Collection<int, \App\Models\Transaction> $transactions
 * @property-read int|null $transactions_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutingItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutingItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutingItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutingItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutingItem whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutingItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutingItem whereOccurredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutingItem whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class OutingItem extends Model
{
    protected $fillable = [
        'name',
        'occurred_at',
        'description',
    ];
    protected $table = 'outings_items';

    public function outings(): BelongsToMany
    {
        return $this->belongsToMany(
            Outing::class,
            'outings_items_outings',
            'outing_item_id',
            'outing_id'
        );
    }

    public function transactions (): BelongsToMany
    {
        return $this->belongsToMany(
            Transaction::class,
            'outings_items_transactions',
            'outing_item_id',
            'transaction_id'
        );
    }

    public static function getList($filters = []): Collection
    {
        $query = self::query()
            ->select(['id', 'occurred_at'])
            ->with([
                'outings:id,name,amount',
                'outings.labels:id,appellation'
            ])
            ->withSum('transactions', 'amount')
            ->withSum('outings', 'amount')
            ->oldest('occurred_at')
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
            ->with(['outings:id,amount']);

        if (!empty($filters)) {
            $query = self::applyFilters($query, $filters);
        }

        $results = $query->get();

        if (empty($results)) {
            return 0;
        }

        return 0;
        dd($results->toArray());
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
            ->select(['id', 'occurred_at', 'description'])
            ->with([
                'transactions:id,amount,beneficiary_id',
                'transactions.beneficiary:id,raw_name,pretty_name',
                'outings:id,name,amount'
            ])
            ->where('id', $id)
            ->firstOrFail();
    }
}
