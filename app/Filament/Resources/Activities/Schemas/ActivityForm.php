<?php

namespace App\Filament\Resources\Activities\Schemas;

use App\Models\Activity;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Kegiatan')
                ->description('Masukkan informasi utama kegiatan.')
                ->schema([
                    TextInput::make('judul')
                        ->label('Nama Kegiatan')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (Set $set, ?string $state) {
                            $set('slug', Str::slug($state ?? ''));
                        })
                        ->placeholder('Masukkan nama kegiatan')
                        ->columnSpanFull(),

                    TextInput::make('slug')
                        ->label('Slug URL')
                        ->required()
                        ->maxLength(255)
                        ->rules(fn (?Activity $record): array => [
                            Rule::unique('activities', 'slug')->ignore($record?->id),
                        ])
                        ->helperText('Slug digunakan sebagai alamat URL kegiatan.')
                        ->columnSpanFull(),

                    Textarea::make('ringkasan')
                        ->label('Deskripsi Singkat')
                        ->rows(3)
                        ->maxLength(1000)
                        ->placeholder('Tuliskan deskripsi singkat kegiatan.')
                        ->columnSpanFull(),

                    RichEditor::make('konten')
                        ->label('Cerita Kegiatan')
                        ->toolbarButtons([
                            'bold',
                            'italic',
                            'underline',
                            'bulletList',
                            'orderedList',
                            'link',
                            'undo',
                            'redo',
                        ])
                        ->columnSpanFull(),
                ])
                ->columns(2)
                ->columnSpanFull(),

            Section::make('Waktu dan Lokasi')
                ->description('Atur tanggal dan tempat pelaksanaan kegiatan.')
                ->schema([
                    DatePicker::make('tanggal')
                        ->label('Tanggal Kegiatan')
                        ->required()
                        ->native(false),

                    TextInput::make('lokasi')
                        ->label('Lokasi Kegiatan')
                        ->maxLength(255)
                        ->placeholder('Contoh: Balai Warga'),
                ])
                ->columns(2)
                ->columnSpanFull(),

            Section::make('Dokumentasi Kegiatan')
                ->description('Unggah foto sampul dan maksimal 10 foto galeri.')
                ->schema([
                    FileUpload::make('gambar')
                        ->label('Foto Sampul')
                        ->image()
                        ->disk('public')
                        ->directory('activities')
                        ->visibility('public')
                        ->acceptedFileTypes([
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                        ])
                        ->maxSize(5120)
                        ->imagePreviewHeight('250')
                        ->helperText('JPG, PNG, WEBP. Maksimal 5 MB.')
                        ->columnSpanFull(),

                    FileUpload::make('galeri')
                        ->label('Galeri Foto')
                        ->image()
                        ->multiple()
                        ->maxFiles(10)
                        ->reorderable()
                        ->disk('public')
                        ->directory('activities/gallery')
                        ->visibility('public')
                        ->acceptedFileTypes([
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                        ])
                        ->maxSize(5120)
                        ->imagePreviewHeight('150')
                        ->helperText('Maksimal 10 foto. Setiap foto maksimal 5 MB.')
                        ->columnSpanFull(),
                ])
                ->columnSpanFull(),

            Section::make('Publikasi')
                ->description('Atur status penayangan kegiatan.')
                ->schema([
                    Select::make('status')
                        ->label('Status Kegiatan')
                        ->options([
                            'draft' => 'Draft',
                            'published' => 'Dipublikasikan',
                        ])
                        ->default('draft')
                        ->required()
                        ->native(false),

                    DateTimePicker::make('published_at')
                        ->label('Tanggal Publikasi')
                        ->seconds(false)
                        ->native(false)
                        ->helperText('Isi waktu publikasi kegiatan.'),
                ])
                ->columns(2)
                ->columnSpanFull(),
        ]);
    }
}
