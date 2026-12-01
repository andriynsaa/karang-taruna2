<?php

namespace App\Filament\Resources\GalleryYears\Pages;

use App\Filament\Resources\GalleryYears\GalleryYearResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGalleryYears extends ListRecords
{
    protected static string $resource = GalleryYearResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
