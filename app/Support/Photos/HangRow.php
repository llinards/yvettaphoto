<?php

namespace App\Support\Photos;

use App\Models\Photo;
use Illuminate\Support\Collection;

final readonly class HangRow
{
    /**
     * @param  Collection<int, Photo>  $photos
     */
    public function __construct(public Collection $photos) {}

    public function ratio(): float
    {
        return round($this->photos->sum(fn (Photo $photo): float => $photo->ratio()), 4);
    }

    /**
     * The widest the row can be before one of its photos would be enlarged.
     */
    public function nativeWidth(): int
    {
        return (int) $this->photos->min(fn (Photo $photo): float => $photo->width / $photo->ratio() * $this->ratio());
    }

    /**
     * How wide the photo is on screen, for the browser to pick the right file.
     */
    public function sizesFor(Photo $photo): string
    {
        $share = round($photo->ratio() / $this->ratio(), 3);

        return "(min-width: 1440px) calc(1312px * {$share}), (min-width: 768px) calc(92vw * {$share}), 100vw";
    }
}
