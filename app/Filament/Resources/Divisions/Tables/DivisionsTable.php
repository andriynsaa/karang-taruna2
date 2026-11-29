<?php

namespace App\Filament\Resources\Divisions\Tables;

use App\Models\Division;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DivisionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                    ->label('Foto')
                    ->disk('public')
                    ->square()
                    ->size(55),

                TextColumn::make('nama_divisi')
                    ->label('Nama Divisi')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(70)
                    ->placeholder('Belum ada deskripsi'),

                TextColumn::make('urutan')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter(),

                TextColumn::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('urutan')
            ->recordActions([
                EditAction::make()
                    ->label('Edit'),

                DeleteAction::make()
                    ->label('Hapus')
                    ->requiresConfirmation()
                    ->modalHeading('Hapus Divisi')
                    ->modalDescription(
                        fn (Division $record): string =>
                            'Divisi "' . $record->nama_divisi . '" memiliki '
                            . $record->members()->count()
                            . ' anggota. Jika dihapus, seluruh anggota dan foto terkait juga akan dihapus. Tindakan ini tidak dapat dibatalkan.'
                    ),
            ]);
    }
}
