<?php

namespace App\Filament\Resources\Registrations\Tables;

use App\Models\Member;
use App\Models\Registration;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;

class RegistrationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_lengkap')
                    ->label('Nama Pendaftar')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('nomor_whatsapp')
                    ->label('WhatsApp')
                    ->searchable(),

                TextColumn::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'laki_laki' => 'Laki-laki',
                        'perempuan' => 'Perempuan',
                        default => $state,
                    })
                    ->badge(),

                TextColumn::make('created_at')
                    ->label('Tanggal Daftar')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'menunggu' => 'warning',
                        'diterima' => 'success',
                        'ditolak' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'menunggu' => 'Menunggu',
                        'diterima' => 'Diterima',
                        'ditolak' => 'Ditolak',
                        default => ucfirst($state),
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Filter Status')
                    ->options([
                        'menunggu' => 'Menunggu',
                        'diterima' => 'Diterima',
                        'ditolak' => 'Ditolak',
                    ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([

                // DETAIL PENDAFTAR
                Action::make('detail')
                    ->label('Detail')
                    ->icon('heroicon-o-eye')
                    ->color('gray')
                    ->schema([
                        TextInput::make('nama_lengkap')
                            ->label('Nama Lengkap')
                            ->disabled(),

                        TextInput::make('tempat_lahir')
                            ->label('Tempat Lahir')
                            ->disabled(),

                        TextInput::make('tanggal_lahir')
                            ->label('Tanggal Lahir')
                            ->disabled(),

                        TextInput::make('jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->disabled(),

                        Textarea::make('alamat')
                            ->label('Alamat Lengkap')
                            ->disabled()
                            ->columnSpanFull(),

                        TextInput::make('nomor_whatsapp')
                            ->label('Nomor WhatsApp')
                            ->disabled(),

                        TextInput::make('status')
                            ->label('Status Pendaftaran')
                            ->disabled(),

                        Textarea::make('catatan_admin')
                            ->label('Catatan Admin')
                            ->disabled()
                            ->columnSpanFull(),
                    ])
                    ->fillForm(fn(Registration $record): array => [
                        'nama_lengkap' => $record->nama_lengkap,
                        'tempat_lahir' => $record->tempat_lahir,
                        'tanggal_lahir' => $record->tanggal_lahir
                            ? \Carbon\Carbon::parse($record->tanggal_lahir)->format('d-m-Y')
                            : null,
                        'jenis_kelamin' => $record->jenis_kelamin === 'laki_laki'
                            ? 'Laki-laki'
                            : 'Perempuan',
                        'alamat' => $record->alamat,
                        'nomor_whatsapp' => $record->nomor_whatsapp,
                        'status' => ucfirst($record->status),
                        'catatan_admin' => $record->catatan_admin,
                    ])
                    ->modalHeading('Detail Pendaftaran')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup'),

                // TERIMA PENDAFTARAN
                Action::make('terima')
                    ->label('Terima')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn(Registration $record): bool => $record->status === 'menunggu')
                    ->requiresConfirmation()
                    ->modalHeading('Terima Pendaftaran?')
                    ->modalDescription('Pendaftar akan otomatis dimasukkan ke dalam data Kelola Anggota.')
                    ->modalSubmitActionLabel('Ya, Terima')
                    ->action(function (Registration $record): void {
                        DB::transaction(function () use ($record) {
                            $pendaftaran = Registration::query()
                                ->lockForUpdate()
                                ->findOrFail($record->id);

                            if ($pendaftaran->status !== 'menunggu' || $pendaftaran->member_id !== null) {
                                Notification::make()
                                    ->warning()
                                    ->title('Pendaftaran sudah diproses.')
                                    ->send();

                                return;
                            }

                            $anggota = Member::create([
                                'division_id' => null,
                                'nama_lengkap' => $pendaftaran->nama_lengkap,
                                'jabatan' => 'anggota',
                                'urutan' => (Member::max('urutan') ?? 0) + 1,
                            ]);

                            $pendaftaran->update([
                                'status' => 'diterima',
                                'member_id' => $anggota->id,
                            ]);
                        });

                        Notification::make()
                            ->success()
                            ->title('Pendaftaran berhasil diterima.')
                            ->body('Data pendaftar telah ditambahkan ke Kelola Anggota.')
                            ->send();
                    }),

                // TOLAK PENDAFTARAN
                Action::make('tolak')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn(Registration $record): bool => $record->status === 'menunggu')
                    ->schema([
                        Textarea::make('catatan_admin')
                            ->label('Alasan Penolakan')
                            ->placeholder('Tuliskan alasan penolakan...')
                            ->required()
                            ->rows(3),
                    ])
                    ->modalHeading('Tolak Pendaftaran')
                    ->modalSubmitActionLabel('Tolak Pendaftaran')
                    ->action(function (Registration $record, array $data): void {
                        if ($record->status !== 'menunggu') {
                            Notification::make()
                                ->warning()
                                ->title('Pendaftaran sudah diproses.')
                                ->send();

                            return;
                        }

                        $record->update([
                            'status' => 'ditolak',
                            'catatan_admin' => $data['catatan_admin'],
                        ]);

                        Notification::make()
                            ->success()
                            ->title('Pendaftaran berhasil ditolak.')
                            ->send();
                    }),
            ]);
    }
}
