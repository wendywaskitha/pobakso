<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TableResource\Pages;
use App\Models\Table as TableModel;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class TableResource extends Resource
{
    protected static ?string $model = TableModel::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Manajemen Meja';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'nomor_meja';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $available = static::getModel()::where('status', 'available')->count();
        $occupied = static::getModel()::where('status', 'occupied')->count();

        if ($occupied > 0) {
            return 'warning';
        }

        return 'success';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Meja')
                    ->description('Masukkan detail meja restoran')
                    ->icon('heroicon-o-rectangle-stack')
                    ->schema([
                        Forms\Components\TextInput::make('nomor_meja')
                            ->required()
                            ->numeric()
                            ->unique(ignoreRecord: true)
                            ->label('Nomor Meja')
                            ->placeholder('Contoh: 1, 2, 3')
                            ->helperText('Nomor unik untuk mengidentifikasi meja')
                            ->columnSpanFull()
                            ->minValue(1)
                            ->maxValue(999),
                        Forms\Components\Select::make('status')
                            ->options([
                                'available' => 'Tersedia',
                                'occupied' => 'Sedang Digunakan',
                            ])
                            ->default('available')
                            ->required()
                            ->label('Status')
                            ->helperText('Status ketersediaan meja')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nomor_meja')
                    ->label('Nomor Meja')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color(fn(string $state): string => 'gray')
                    ->weight('bold')
                    ->icon('heroicon-o-rectangle-stack'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'available' => 'success',
                        'occupied' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'available' => 'Tersedia',
                        'occupied' => 'Sedang Digunakan',
                        default => $state,
                    })
                    ->icon(fn(string $state): string => match ($state) {
                        'available' => 'heroicon-o-check-circle',
                        'occupied' => 'heroicon-o-x-circle',
                        default => 'heroicon-o-question-mark-circle',
                    }),
                Tables\Columns\TextColumn::make('activeOrder.id')
                    ->label('Order Aktif')
                    ->default('-')
                    ->url(fn(TableModel $record): ?string => $record->activeOrder ? '/admin/table-orders/' . $record->activeOrder->id : null),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'available' => 'Tersedia',
                        'occupied' => 'Sedang Digunakan',
                    ])
                    ->label('Filter Status'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->icon('heroicon-m-pencil-square'),
                Tables\Actions\DeleteAction::make()
                    ->icon('heroicon-m-trash')
                    ->hidden(fn(TableModel $record): bool => $record->isOccupied()),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->hidden(
                            fn(?Collection $records): bool =>
                            is_null($records) || $records->isEmpty() || $records->some(fn($record) => $record->isOccupied())
                        ),
                ]),
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->label('Tambah Meja Pertama')
                    ->icon('heroicon-o-plus'),
            ])
            ->emptyStateHeading('Belum ada meja')
            ->emptyStateDescription('Tambahkan meja restoran untuk memulai sistem dine-in')
            ->emptyStateIcon('heroicon-o-rectangle-stack');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTables::route('/'),
            'create' => Pages\CreateTable::route('/create'),
            'edit' => Pages\EditTable::route('/{record}/edit'),
        ];
    }
}
