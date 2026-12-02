<?php

namespace App\Filament\Resources\Members\Schemas;

use App\Models\Member;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        $jabatanOrganisasi = [
            'penasihat',
            'pembina',
            'ketua_karang_taruna',
            'wakil_ketua',
            'sekretaris_1',
            'sekretaris_2',
            'bendahara_1',
            'bendahara_2',
            'pengurus_lainnya',
        ];

        $jabatanDivisi = [
            'ketua',
            'wakil',
            'anggota',
        ];

        return $schema->components([
            Section::make('Informasi Anggota')
                ->description('Masukkan informasi pengurus organisasi atau anggota divisi Karang Taruna.')
                ->schema([
                    TextInput::make('nama_lengkap')
                        ->label('Nama Lengkap')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Masukkan nama lengkap'),

                    Select::make('jabatan')
                        ->label('Jabatan')
                        ->options([
                            'penasihat' => 'Penasihat',
                            'pembina' => 'Pembina',
                            'ketua_karang_taruna' => 'Ketua Karang Taruna',
                            'wakil_ketua' => 'Wakil Ketua',
                            'sekretaris_1' => 'Sekretaris 1',
                            'sekretaris_2' => 'Sekretaris 2',
                            'bendahara_1' => 'Bendahara 1',
                            'bendahara_2' => 'Bendahara 2',
                            'pengurus_lainnya' => 'Pengurus Lainnya',

                            'ketua' => 'Ketua Divisi',
                            'wakil' => 'Wakil Divisi',
                            'anggota' => 'Anggota Divisi',
                        ])
                        ->required()
                        ->native(false)
                        ->searchable()
                        ->live()
                        ->afterStateUpdated(function (Set $set, $state) use ($jabatanOrganisasi) {
                            if (in_array($state, $jabatanOrganisasi, true)) {
                                $set('division_id', null);
                            }
                        })
                        ->placeholder('Pilih jabatan')
                        ->rules(function (Get $get, ?Member $record) use ($jabatanOrganisasi): array {
                            $jabatan = $get('jabatan');
                            $divisionId = $get('division_id');

                            if ($jabatan === 'pengurus_lainnya') {
                                return [];
                            }

                            if (in_array($jabatan, $jabatanOrganisasi, true)) {
                                return [
                                    Rule::unique('members', 'jabatan')
                                        ->whereNull('division_id')
                                        ->ignore($record?->id),
                                ];
                            }

                            if (
                                in_array($jabatan, ['ketua', 'wakil'], true) &&
                                $divisionId
                            ) {
                                return [
                                    Rule::unique('members', 'jabatan')
                                        ->where('division_id', $divisionId)
                                        ->ignore($record?->id),
                                ];
                            }

                            return [];
                        })
                        ->validationMessages([
                            'unique' => 'Jabatan tersebut sudah terisi. Silakan pilih jabatan lain.',
                        ]),

                    Select::make('division_id')
                        ->label('Divisi')
                        ->relationship('division', 'nama_divisi')
                        ->searchable()
                        ->preload()
                        ->live()
                        ->placeholder('Pilih divisi')
                        ->visible(fn (Get $get): bool => in_array(
                            $get('jabatan'),
                            $jabatanDivisi,
                            true
                        ))
                        ->required(fn (Get $get): bool => in_array(
                            $get('jabatan'),
                            $jabatanDivisi,
                            true
                        )),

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
