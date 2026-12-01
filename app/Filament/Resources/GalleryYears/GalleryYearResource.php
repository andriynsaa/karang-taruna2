<?php

namespace App\Filament\Resources\GalleryYears;

use App\Filament\Resources\GalleryYears\Pages\CreateGalleryYear;
use App\Filament\Resources\GalleryYears\Pages\EditGalleryYear;
use App\Filament\Resources\GalleryYears\Pages\ListGalleryYears;
use App\Filament\Resources\GalleryYears\Schemas\GalleryYearForm;
use App\Filament\Resources\GalleryYears\Tables\GalleryYearsTable;
use App\Models\GalleryYear;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Filament\Resources\GalleryYears\Pages\ManageGalleryPhotos;

class GalleryYearResource extends Resource
{
    protected static ?string $model = GalleryYear::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?string $navigationLabel = 'Kelola Galeri';

    protected static ?string $modelLabel = 'Tahun Galeri';

    protected static ?string $pluralModelLabel = 'Tahun Galeri';

    protected static ?string $recordTitleAttribute = 'year';

    public static function form(Schema $schema): Schema
    {
        return GalleryYearForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GalleryYearsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGalleryYears::route('/'),
            'create' => CreateGalleryYear::route('/create'),
            'edit' => EditGalleryYear::route('/{record}/edit'),
            'photos' => ManageGalleryPhotos::route('/{record}/photos'),
        ];
    }
}
