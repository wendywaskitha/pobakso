<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TableOrderResource\Pages;
use App\Filament\Resources\TableOrderResource\RelationManagers\TableOrderItemsRelationManager;
use App\Models\TableOrder;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class TableOrderResource extends Resource
{
    protected static ?string $model = TableOrder::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Manajemen Meja';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'id';

    protected static ?string $navigationLabel = 'Riwayat Order Meja';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'active')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $active = static::getModel()::where('status', 'active')->count();

        if ($active > 0) {
            return 'warning';
        }

        return 'success';
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informasi Order')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->schema([
                        Infolists\Components\TextEntry::make('id')
                            ->label('ID Order')
                            ->badge()
                            ->color('primary'),
                        Infolists\Components\TextEntry::make('table.nomor_meja')
                            ->label('Nomor Meja')
                            ->badge()
                            ->color('warning')
                            ->icon('heroicon-o-rectangle-stack')
                            ->formatStateUsing(fn(string $state): string => 'Meja #' . $state),
                        Infolists\Components\TextEntry::make('user.name')
                            ->label('Kasir')
                            ->icon('heroicon-o-user'),
                        Infolists\Components\TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'active' => 'warning',
                                'paid' => 'success',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                'active' => 'Aktif',
                                'paid' => 'Lunas',
                                default => $state,
                            })
                            ->icon(fn(string $state): string => match ($state) {
                                'active' => 'heroicon-o-clock',
                                'paid' => 'heroicon-o-check-circle',
                                default => 'heroicon-o-question-mark-circle',
                            }),
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Tanggal Dibuat')
                            ->dateTime('d M Y, H:i:s')
                            ->icon('heroicon-o-clock'),
                    ]),
                Infolists\Components\Section::make('Pembayaran')
                    ->icon('heroicon-o-banknotes')
                    ->visible(fn(TableOrder $record): bool => $record->status === 'paid')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('total')
                                    ->label('Total')
                                    ->money('IDR')
                                    ->size('xl')
                                    ->color('success')
                                    ->weight('bold'),
                                Infolists\Components\TextEntry::make('paid')
                                    ->label('Dibayar')
                                    ->money('IDR')
                                    ->size('xl'),
                                Infolists\Components\TextEntry::make('change')
                                    ->label('Kembalian')
                                    ->money('IDR')
                                    ->size('xl')
                                    ->color('warning'),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('table.nomor_meja')
                    ->label('Meja')
                    ->badge()
                    ->color('warning')
                    ->icon('heroicon-o-rectangle-stack')
                    ->formatStateUsing(fn(string $state): string => '#' . $state),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'active' => 'warning',
                        'paid' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'active' => 'Aktif',
                        'paid' => 'Lunas',
                        default => $state,
                    })
                    ->icon(fn(string $state): string => match ($state) {
                        'active' => 'heroicon-o-clock',
                        'paid' => 'heroicon-o-check-circle',
                        default => 'heroicon-o-question-mark-circle',
                    }),
                Tables\Columns\TextColumn::make('total')
                    ->money('IDR')
                    ->sortable()
                    ->label('Total')
                    ->color('success')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('paid')
                    ->money('IDR')
                    ->sortable()
                    ->label('Dibayar')
                    ->visible(fn(?TableOrder $record): bool => $record && $record->status === 'paid'),
                Tables\Columns\TextColumn::make('change')
                    ->money('IDR')
                    ->label('Kembalian')
                    ->color('warning')
                    ->visible(fn(?TableOrder $record): bool => $record && $record->status === 'paid'),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Kasir')
                    ->icon('heroicon-o-user-circle')
                    ->badge(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->label('Tanggal')
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => 'Aktif',
                        'paid' => 'Lunas',
                    ])
                    ->label('Filter Status'),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('date_from')
                            ->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('date_to')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['date_from'], fn($q) => $q->whereDate('created_at', '>=', $data['date_from']))
                            ->when($data['date_to'], fn($q) => $q->whereDate('created_at', '<=', $data['date_to']));
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['date_from'] ?? null) {
                            $indicators[] = 'Dari: ' . $data['date_from']->format('d M Y');
                        }
                        if ($data['date_to'] ?? null) {
                            $indicators[] = 'Sampai: ' . $data['date_to']->format('d M Y');
                        }
                        return $indicators;
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->icon('heroicon-m-eye')
                    ->label('Lihat Detail'),
            ])
            ->bulkActions([
                //
            ])
            ->emptyStateActions([
                Tables\Actions\Action::make('go_to_pos')
                    ->label('Buat Order di Kasir')
                    ->url('/kasir')
                    ->icon('heroicon-o-shopping-bag'),
            ])
            ->emptyStateHeading('Belum ada order meja')
            ->emptyStateDescription('Order dari kasir akan muncul di sini')
            ->emptyStateIcon('heroicon-o-clipboard-document-list')
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            TableOrderItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTableOrders::route('/'),
            'view' => Pages\ViewTableOrder::route('/{record}'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }
}
