<?php

namespace App\Models;

use App\Models\Concerns\HasFixedSlug;
use App\Models\Concerns\HasPhotos;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;

#[Fillable(['title', 'body', 'published_at', 'is_visible', 'search_description'])]
class Post extends Model implements HasMedia
{
    /** @use HasFactory<PostFactory> */
    use HasFactory, HasFixedSlug, HasPhotos;

    /**
     * The beginning of the text, without its formatting.
     */
    public function excerpt(int $length = 160): string
    {
        $text = html_entity_decode(strip_tags((string) preg_replace('~</(p|li|h\d|blockquote)>|<br\s*/?>~', ' ', $this->body)));

        return Str::limit(Str::squish($text), $length, '…', preserveWords: true);
    }

    /**
     * What visitors see, newest first.
     *
     * @param  Builder<Post>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_visible', true)->latest('published_at')->latest('id');
    }

    protected function photoName(): string
    {
        return $this->title;
    }

    /**
     * @return array{published_at: 'datetime', is_visible: 'boolean'}
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_visible' => 'boolean',
        ];
    }
}
