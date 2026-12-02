<?php

namespace App\Filament\Resources\Members\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                    ->label('Foto')
                    ->disk('public')
                    ->circular()
                    ->size(55),

                TextColumn::make('nama_lengkap')
                    ->label('Nama Anggota')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('division.nama_divisi')
                    ->label('Divisi')
                    ->placeholder('Pengurus Organisasi')
                    ->searchable()
                    ->sortable()
                    ->badge(),

                TextColumn::make('jabatan')
                    ->label('Jabatan')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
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
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('urutan')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter(),

                TextColumn::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('division_id')
                    ->label('Filter Divisi')
                    ->relationship('division', 'nama_divisi')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('jabatan')
                    ->label('Filter Jabatan')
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
                    ]),
            ])
            ->defaultSort('division_id')
            ->recordActions([
                EditAction::make()
                    ->label('Edit'),

                DeleteAction::make()
                    ->label('Hapus')
                    ->requiresConfirmation()
                    ->modalHeading('Hapus Anggota')
                    ->modalDescription(
                        'Apakah kamu yakin ingin menghapus data anggota ini? Foto anggota juga akan dihapus.'
                    ),
            ]);
    }
}
