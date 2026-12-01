<?php

namespace App\Filament\Resources\GalleryYears\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class GalleryYearForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('year')
                ->label('Tahun Galeri')
                ->required()
                ->numeric()
                ->integer()
                ->minValue(2000)
                ->maxValue(2100)
                ->unique(
                    table: 'gallery_years',
                    column: 'year',
                    ignoreRecord: true,
                )
                ->placeholder('Contoh: 2027')
                ->helperText('Buat satu kelompok untuk setiap tahun. Foto dapat ditambahkan setelah tahun dibuat.')
                ->columnSpanFull(),
        ]);
    }
}
