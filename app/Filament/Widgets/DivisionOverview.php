<?php

namespace App\Filament\Widgets;

use App\Models\Division;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class DivisionOverview extends TableWidget
{
    protected static ?string $heading = 'Daftar Divisi';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn (): Builder => Division::query()
                    ->withCount('members')
            )
            ->columns([
                TextColumn::make('nama_divisi')
                    ->label('Nama Divisi')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(60)
                    ->placeholder('Belum ada deskripsi'),

                TextColumn::make('members_count')
                    ->label('Jumlah Anggota')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('urutan')
                    ->label('Urutan')
                    ->sortable(),
            ])
            ->defaultSort('urutan');
    }
}
