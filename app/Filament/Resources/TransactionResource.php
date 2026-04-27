<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Filament\Resources\TransactionResource\RelationManagers\ItemsRelationManager;
use App\Models\Transaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationGroup = 'Keuangan';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'invoice_code';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Transaksi')
                    ->schema([
                        Forms\Components\TextInput::make('invoice_code')
                            ->disabled()
                            ->label('Kode Invoice')
                            ->columnSpanFull(),
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('total')
                                    ->disabled()
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->label('Total'),
                                Forms\Components\TextInput::make('paid')
                                    ->disabled()
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->label('Dibayar'),
                                Forms\Components\TextInput::make('change')
                                    ->disabled()
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->label('Kembalian'),
                            ]),
                        Forms\Components\Select::make('user_id')
                            ->disabled()
                            ->relationship('user', 'name')
                            ->label('Kasir'),
                    ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informasi Transaksi')
                    ->icon('heroicon-o-shopping-bag')
                    ->schema([
                        Infolists\Components\TextEntry::make('invoice_code')
                            ->label('Kode Invoice')
                            ->badge()
                            ->color('primary'),
                        Infolists\Components\TextEntry::make('user.name')
                            ->label('Kasir')
                            ->icon('heroicon-o-user'),
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Tanggal & Waktu')
                            ->dateTime('d M Y, H:i:s')
                            ->icon('heroicon-o-clock'),
                    ]),
                Infolists\Components\Section::make('Pembayaran')
                    ->icon('heroicon-o-banknotes')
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
                Tables\Columns\TextColumn::make('invoice_code')
                    ->searchable()
                    ->label('Invoice')
                    ->weight('bold')
                    ->icon('heroicon-o-document-text')
                    ->iconColor('primary')
                    ->copyable(),
                Tables\Columns\TextColumn::make('total')
                    ->money('IDR')
                    ->sortable()
                    ->label('Total')
                    ->color('success')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('paid')
                    ->money('IDR')
                    ->sortable()
                    ->label('Dibayar'),
                Tables\Columns\TextColumn::make('change')
                    ->money('IDR')
                    ->label('Kembalian')
                    ->color('warning'),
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
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('date_from')
                            ->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('date_to')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['date_from'], fn ($q) => $q->whereDate('created_at', '>=', $data['date_from']))
                            ->when($data['date_to'], fn ($q) => $q->whereDate('created_at', '<=', $data['date_to']));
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
                    ->label('Mulai Transaksi di Kasir')
                    ->url('/kasir')
                    ->icon('heroicon-o-shopping-bag'),
            ])
            ->emptyStateHeading('Belum ada transaksi')
            ->emptyStateDescription('Transaksi dari kasir akan muncul di sini')
            ->emptyStateIcon('heroicon-o-shopping-bag')
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            ItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTransactions::route('/'),
            'view' => Pages\ViewTransaction::route('/{record}'),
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
