<?php

namespace App\Models;

use Database\Factories\NewsImageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['image_location', 'news_id'])]
class NewsImage extends Model
{
    /** @use HasFactory<NewsImageFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<News, $this>
     */
    public function news(): BelongsTo
    {
        return $this->belongsTo(News::class);
    }
}
