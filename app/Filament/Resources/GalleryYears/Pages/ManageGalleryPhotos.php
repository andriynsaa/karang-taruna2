<?php

namespace App\Filament\Resources\GalleryYears\Pages;

use App\Filament\Resources\GalleryYears\GalleryYearResource;
use App\Models\GalleryYear;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;

class ManageGalleryPhotos extends Page
{
    use WithFileUploads;

    protected static string $resource = GalleryYearResource::class;

    protected string $view = 'filament.resources.gallery-years.pages.manage-gallery-photos';

    public GalleryYear $galleryYear;

    public array $uploads = [];

    public function mount(int | string $record): void
    {
        $this->galleryYear = GalleryYear::findOrFail($record);
    }

    public function savePhotos(bool $notify = true): bool
    {
        $this->validate([
            'uploads' => ['required', 'array', 'min:1', 'max:10'],
            'uploads.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:25600',
            ],
        ]);

        $photos = $this->galleryYear->photos ?? [];

        foreach ($this->uploads as $upload) {
            $photos[] = $upload->store(
                "gallery/{$this->galleryYear->year}",
                'public'
            );
        }

        $this->galleryYear->update([
            'photos' => array_values($photos),
        ]);

        $this->reset('uploads');

        if ($notify) {
            Notification::make()
                ->title('Semua foto berhasil diunggah')
                ->success()
                ->send();
        }
        return true;
    }

    public function deletePhoto(string $path): void
    {
        $photos = $this->galleryYear->photos ?? [];

        if (
            ! in_array($path, $photos, true) ||
            ! Str::startsWith($path, "gallery/{$this->galleryYear->year}/")
        ) {
            return;
        }

        Storage::disk('public')->delete($path);

        $this->galleryYear->update([
            'photos' => array_values(
                array_filter($photos, fn($photo) => $photo !== $path)
            ),
        ]);

        Notification::make()
            ->title('Foto berhasil dihapus')
            ->success()
            ->send();
    }
}
