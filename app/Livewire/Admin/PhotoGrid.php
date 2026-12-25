<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\CleansInput;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Series;
use App\Support\Photos\PhotoUpload;
use App\Support\Reorder;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Filesystem\AwsS3V3Adapter;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * The photos of a series or a news post: add, arrange, describe, download and delete. Every change is saved at once.
 *
 * @property-read Collection<int, Photo> $photos
 * @property-read ?Photo $openPhoto
 */
class PhotoGrid extends Component
{
    use CleansInput, WithFileUploads;

    public Series|Post $owner;

    /** @var array<int, TemporaryUploadedFile> */
    public array $uploads = [];

    /** @var list<int> The photos of the latest upload, marked as new in the list. */
    #[Locked]
    public array $newPhotoIds = [];

    /** @var list<string> The files of the latest upload that are not photos, with the reason. */
    #[Locked]
    public array $problems = [];

    #[Locked]
    public ?int $openPhotoId = null;

    public ?string $title = null;

    public ?string $alt = null;

    /**
     * The browser sends the chosen files one after another, between startAdding() and finishAdding().
     */
    public function startAdding(): void
    {
        $this->reset('newPhotoIds', 'problems');
    }

    public function updatedUploads(): void
    {
        foreach ($this->uploads as $upload) {
            try {
                $this->newPhotoIds[] = PhotoUpload::addTo($this->owner, $upload)->id;
            } catch (ValidationException $exception) {
                $this->problems[] = "{$upload->getClientOriginalName()}: {$exception->validator->errors()->first()}";
            }
        }

        $this->uploads = [];
        unset($this->photos);
    }

    public function finishAdding(): void
    {
        if ($this->newPhotoIds !== []) {
            Flux::toast(
                heading: trans_choice('{1} Bilde pievienota|[2,*] Pievienoto bilžu skaits: :count', count($this->newPhotoIds)),
                text: 'Saglabāts. Jaunās bildes ir saraksta beigās.',
                duration: 8000,
                variant: 'success',
            );
        }
    }

    public function sort(int $id, int $index): void
    {
        $ids = $this->owner->photos()->pluck('id');

        Photo::setNewOrder(Reorder::move($ids, $id, $index)->all());
        unset($this->photos);

        Flux::toast('Secība saglabāta.', variant: 'success');
    }

    #[On('open-photo')]
    public function open(int $id): void
    {
        $photo = $this->findPhoto($id);

        $this->openPhotoId = $photo->id;
        $this->title = $photo->title;
        $this->alt = $photo->alt;
        $this->resetErrorBag();
        Flux::modal('photo')->show();
    }

    public function save(): void
    {
        $this->validate(['title' => ['nullable', 'string', 'max:255'], 'alt' => ['nullable', 'string', 'max:1000']]);

        $this->findPhoto($this->openPhotoId)->update([
            'title' => $this->textOrNull($this->title),
            'alt' => $this->textOrNull($this->alt),
        ]);

        unset($this->photos);
        $this->dispatch('photos-changed');
        Flux::modal('photo')->close();
        Flux::toast('Bilde saglabāta.', variant: 'success');
    }

    public function delete(): void
    {
        $this->findPhoto($this->openPhotoId)->delete();

        $this->openPhotoId = null;
        unset($this->photos);
        $this->dispatch('photos-changed');
        Flux::modals()->close();
        Flux::toast('Bilde izdzēsta.', variant: 'success');
    }

    /**
     * Copies the photo, so the cover stays when the photo itself is deleted later.
     */
    public function useAsCover(): void
    {
        $photo = $this->findPhoto($this->openPhotoId);
        $copy = sys_get_temp_dir().'/'.Str::uuid().'.'.$photo->extension;
        File::put($copy, $photo->stream());

        $this->owner->addPhoto($copy, 'cover', ['alt' => $photo->alt, 'source_id' => $photo->id]);

        $this->dispatch('photos-changed');
        Flux::modal('photo')->close();
        Flux::toast('Titulbilde nomainīta.', variant: 'success');
    }

    /**
     * A bucket sends the original itself, through a link that works for a few minutes.
     */
    public function download(): ?StreamedResponse
    {
        $photo = $this->findPhoto($this->openPhotoId);
        $originals = Storage::disk($photo->disk);

        if (! $originals instanceof AwsS3V3Adapter) {
            return $originals->download($photo->getPathRelativeToRoot(), $photo->file_name);
        }

        $this->redirect($originals->temporaryUrl($photo->getPathRelativeToRoot(), now()->addMinutes(5), [
            'ResponseContentDisposition' => HeaderUtils::makeDisposition('attachment', $photo->file_name, Str::ascii($photo->file_name)),
        ]));

        return null;
    }

    /**
     * @return Collection<int, Photo>
     */
    #[Computed]
    public function photos(): Collection
    {
        return $this->owner->photos()->get();
    }

    #[Computed]
    public function openPhoto(): ?Photo
    {
        return $this->photos->firstWhere('id', $this->openPhotoId);
    }

    public function render(): View
    {
        return view('livewire.admin.photo-grid');
    }

    private function findPhoto(?int $id): Photo
    {
        return $this->owner->photos()->findOrFail($id);
    }
}
