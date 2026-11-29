<?php

namespace App\Filament\Resources\Members\Schemas;

use App\Models\Member;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Anggota')
                ->description('Masukkan informasi anggota Karang Taruna.')
                ->schema([
                    TextInput::make('nama_lengkap')
                        ->label('Nama Lengkap')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Masukkan nama lengkap'),

                    Select::make('division_id')
                        ->label('Divisi')
                        ->relationship('division', 'nama_divisi')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live()
                        ->placeholder('Pilih divisi'),

                    Select::make('jabatan')
                        ->label('Jabatan')
                        ->options([
                            'ketua' => 'Ketua',
                            'wakil' => 'Wakil',
                            'anggota' => 'Anggota',
                        ])
                        ->required()
                        ->native(false)
                        ->placeholder('Pilih jabatan')
                        ->rules(function (Get $get, ?Member $record): array {
                            $jabatan = $get('jabatan');
                            $divisionId = $get('division_id');

                            if (
                                ! in_array($jabatan, ['ketua', 'wakil']) ||
                                ! $divisionId
                            ) {
                                return [];
                            }

                            return [
                                Rule::unique('members', 'jabatan')
                                    ->where('division_id', $divisionId)
                                    ->ignore($record?->id),
                            ];
                        })
                        ->validationMessages([
                            'unique' => 'Jabatan ini sudah terisi di divisi yang dipilih.',
                        ]),

                    TextInput::make('urutan')
                        ->label('Urutan Tampil')
                        ->required()
                        ->numeric()
                        ->integer()
                        ->minValue(0)
                        ->default(fn () => (Member::max('urutan') ?? 0) + 1),

                    FileUpload::make('foto')
                        ->label('Foto Anggota')
                        ->image()
                        ->disk('public')
                        ->directory('members')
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
