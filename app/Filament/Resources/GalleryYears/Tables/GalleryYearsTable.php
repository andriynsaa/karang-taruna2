<?php

namespace App\Filament\Resources\GalleryYears\Tables;

use App\Filament\Resources\GalleryYears\GalleryYearResource;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GalleryYearsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('year', 'desc')
            ->columns([
                TextColumn::make('year')
                    ->label('Tahun')
                    ->sortable()
                    ->searchable()
                    ->weight('bold'),

                TextColumn::make('photos')
                    ->label('Jumlah Foto')
                    ->state(fn ($record) => count($record->photos ?? []))
                    ->suffix(' foto'),

                TextColumn::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->recordActions([
                Action::make('photos')
                    ->label('Kelola Foto')
                    ->icon('heroicon-o-photo')
                    ->url(fn ($record): string => GalleryYearResource::getUrl('photos', [
                        'record' => $record,
                    ])),

                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
