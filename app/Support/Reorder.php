<?php

namespace App\Support;

use Illuminate\Support\Collection;

final class Reorder
{
    /**
     * Moves one id to a new place in the list, the way a drag does.
     *
     * @param  Collection<int, int>  $ids
     * @return Collection<int, int>
     */
    public static function move(Collection $ids, int $id, int $index): Collection
    {
        $others = $ids->reject(fn (int $other): bool => $other === $id)->values();
        $others->splice($index, 0, $ids->contains($id) ? [$id] : []);

        return $others;
    }
}
