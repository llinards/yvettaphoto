<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * New records go to the end. The admin can drag them into any order.
 */
trait HasPosition
{
    protected static function bootHasPosition(): void
    {
        static::creating(function (self $model): void {
            $model->position ??= (int) $model->siblings()->max('position') + 1;
        });
    }

    /**
     * @param  Collection<int, int>  $ids  Every sibling's id in the new order.
     */
    public static function putInOrder(Collection $ids): void
    {
        $ids->values()->each(fn (int $id, int $index) => self::whereKey($id)->update(['position' => $index + 1]));
    }

    /**
     * The records that share one order with this one.
     *
     * @return Builder<static>
     */
    protected function siblings(): Builder
    {
        return static::query();
    }
}
