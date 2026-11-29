<?php

namespace App\Filament\Resources\Divisions\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use App\Models\Division;

class DivisionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Divisi')
                    ->description('Masukkan informasi dasar divisi.')
                    ->schema([
                        TextInput::make('nama_divisi')
                            ->label('Nama Divisi')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Divisi Pendidikan'),

                        TextInput::make('urutan')
                            ->label('Urutan Tampil')
                            ->required()
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(fn () => (Division::max('urutan') ?? 0) + 1),

                        Textarea::make('deskripsi')
                            ->label('Deskripsi Divisi')
                            ->rows(5)
                            ->maxLength(5000)
                            ->columnSpanFull()
                            ->placeholder('Tuliskan deskripsi divisi...'),

                        FileUpload::make('foto')
                            ->label('Foto Divisi')
                            ->image()
                            ->disk('public')
                            ->directory('divisions')
                            ->visibility('public')
                            ->acceptedFileTypes([
                                'image/jpeg',
                                'image/png',
                                'image/webp',
                            ])
                            ->maxSize(5120)
                            ->imagePreviewHeight('250')
                            ->helperText('Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
