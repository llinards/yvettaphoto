<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\CleansInput;
use App\Models\Photo;
use App\Models\Section;
use App\Models\Series;
use App\Models\Site;
use App\Support\Photos\PhotoUpload;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

/**
 * A place that shows one photo: a cover, the logo or the image of a page section. Every change is saved at once.
 *
 * @property-read ?Photo $photo
 */
class SinglePhoto extends Component
{
    use CleansInput, WithFileUploads;

    public Site|Series|Section $owner;

    #[Locked]
    public string $collection = 'cover';

    /** @var list<'phone'|'screen'|'square'> The shapes this photo is cropped to. Without any there is nothing to focus. */
    #[Locked]
    public array $crops = [];

    #[Locked]
    public bool $canBeRemoved = false;

    public ?TemporaryUploadedFile $upload = null;

    public ?string $alt = null;

    public function mount(): void
    {
        $this->alt = $this->photo?->alt;
    }

    public function updatedUpload(): void
    {
        $isFirst = $this->photo === null;

        try {
            PhotoUpload::addTo($this->owner, $this->upload, $this->collection, ['alt' => $this->textOrNull($this->alt)]);
        } finally {
            $this->upload = null;
        }

        unset($this->photo);
        Flux::toast(heading: $isFirst ? 'Bilde pievienota' : 'Bilde nomainīta', text: 'Saglabāts.', duration: 8000, variant: 'success');
    }

    public function updatedAlt(): void
    {
        abort_if($this->photo?->source_id !== null, 403);

        $this->validate(['alt' => ['nullable', 'string', 'max:1000']]);

        $this->photo?->update(['alt' => $this->textOrNull($this->alt)]);
        Flux::toast('Apraksts saglabāts.', variant: 'success');
    }

    /**
     * @param  int  $x  Percent from the left edge.
     * @param  int  $y  Percent from the top edge.
     */
    public function setFocus(int $x, int $y): void
    {
        $this->photo?->update(['focus_x' => min(100, max(0, $x)), 'focus_y' => min(100, max(0, $y))]);

        Flux::toast('Redzamā vieta saglabāta.', variant: 'success');
    }

    public function remove(): void
    {
        abort_unless($this->canBeRemoved, 403);

        $this->owner->photosIn($this->collection)->get()->each->delete();
        $this->alt = null;
        unset($this->photo);
        Flux::toast('Bilde noņemta.', variant: 'success');
    }

    #[On('photos-changed')]
    public function refreshPhoto(): void
    {
        unset($this->photo);
        $this->alt = $this->photo?->alt;
    }

    #[Computed]
    public function photo(): ?Photo
    {
        return $this->owner->photosIn($this->collection)->latest('id')->first();
    }

    public function render(): View
    {
        return view('livewire.admin.single-photo');
    }
}
