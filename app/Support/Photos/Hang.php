<?php

namespace App\Support\Photos;

use App\Models\Photo;
use Illuminate\Support\Collection;

/**
 * Hangs the photos of a series in rows, in their own order and uncropped: a pair, a single photo,
 * a pair, and again. Upright photos share a row with more neighbours.
 */
class Hang
{
    /** The combined width a row needs, relative to its height. A landscape photo is about 1.5. */
    private const array RHYTHM = [1.95, 1.3, 1.95];

    /**
     * @param  Collection<int, Photo>  $photos
     * @return Collection<int, HangRow>
     */
    public static function rows(Collection $photos): Collection
    {
        $rows = collect();
        $row = collect();

        foreach ($photos as $photo) {
            $row->push($photo);

            if ($row->sum(fn (Photo $photo): float => $photo->ratio()) >= self::RHYTHM[$rows->count() % count(self::RHYTHM)]) {
                $rows->push(new HangRow($row));
                $row = collect();
            }
        }

        return $row->isEmpty() ? $rows : $rows->push(new HangRow($row));
    }
}
