<?php

namespace App\Filament\Resources\GalleryYears\Pages;

use App\Filament\Resources\GalleryYears\GalleryYearResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGalleryYear extends EditRecord
{
    protected static string $resource = GalleryYearResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
