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
                    ->searchable()
                    ->sortable()
                    ->badge(),

                TextColumn::make('jabatan')
                    ->label('Jabatan')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'ketua' => 'Ketua',
                        'wakil' => 'Wakil',
                        'anggota' => 'Anggota',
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
                        'ketua' => 'Ketua',
                        'wakil' => 'Wakil',
                        'anggota' => 'Anggota',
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
