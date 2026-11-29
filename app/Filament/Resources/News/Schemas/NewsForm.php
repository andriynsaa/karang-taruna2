<?php

namespace App\Filament\Resources\News\Schemas;

use App\Models\News;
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

class NewsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Berita')
                ->description('Masukkan informasi utama berita.')
                ->schema([
                    TextInput::make('judul')
                        ->label('Judul Berita')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (Set $set, ?string $state) {
                            $set('slug', Str::slug($state ?? ''));
                        })
                        ->placeholder('Masukkan judul berita')
                        ->columnSpanFull(),

                    TextInput::make('slug')
                        ->label('Slug URL')
                        ->required()
                        ->maxLength(255)
                        ->rules(fn (?News $record): array => [
                            Rule::unique('news', 'slug')->ignore($record?->id),
                        ])
                        ->helperText('Slug digunakan sebagai alamat URL berita.')
                        ->columnSpanFull(),

                    Textarea::make('ringkasan')
                        ->label('Ringkasan Berita')
                        ->rows(4)
                        ->maxLength(1000)
                        ->placeholder('Masukkan ringkasan singkat berita')
                        ->columnSpanFull(),

                    RichEditor::make('konten')
                        ->label('Isi Berita')
                        ->required()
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

                    FileUpload::make('gambar')
                        ->label('Gambar Utama Berita')
                        ->image()
                        ->disk('public')
                        ->directory('news')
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

            Section::make('Publikasi')
                ->description('Atur status dan waktu publikasi berita.')
                ->schema([
                    Select::make('status')
                        ->label('Status Berita')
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
                        ->helperText('Isi tanggal publikasi berita.'),
                ])
                ->columns(2)
                ->columnSpanFull(),
        ]);
    }
}
