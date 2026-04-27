<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExpenseResource\Pages;
use App\Models\Expense;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExpenseResource extends Resource
{
    protected static ?string $model = Expense::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationGroup = 'Keuangan';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Pengeluaran')
                    ->description('Catat pengeluaran operasional')
                    ->icon('heroicon-o-banknotes')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->label('Nama Pengeluaran')
                            ->placeholder('Contoh: Gas, Listrik, Air, Transport')
                            ->helperText('Jenis pengeluaran yang dikeluarkan')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('amount')
                            ->required()
                            ->numeric()
                            ->prefix('Rp')
                            ->label('Jumlah')
                            ->helperText('Total nominal pengeluaran')
                            ->columnSpanFull(),
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\DatePicker::make('date')
                                    ->required()
                                    ->native(false)
                                    ->label('Tanggal')
                                    ->helperText('Tanggal pengeluaran')
                                    ->displayFormat('d/m/Y'),
                                Forms\Components\Select::make('note')
                                    ->label('Kategori')
                                    ->options([
                                        'Gaji' => 'Gaji',
                                        'Gas' => 'Gas',
                                        'Listrik' => 'Listrik',
                                        'Air' => 'Air',
                                        'Transport' => 'Transport',
                                        'Bahan Baku' => 'Bahan Baku',
                                        'Lainnya' => 'Lainnya',
                                    ])
                                    ->helperText('Pilih kategori pengeluaran'),
                            ]),
                        Forms\Components\Textarea::make('note')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->label('Catatan Tambahan')
                            ->placeholder('Detail tambahan (opsional)')
                            ->rows(3),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->label('Nama Pengeluaran')
                    ->weight('bold')
                    ->icon('heroicon-o-banknotes')
                    ->iconColor('danger'),
                Tables\Columns\TextColumn::make('amount')
                    ->money('IDR')
                    ->sortable()
                    ->label('Jumlah')
                    ->color('danger')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('date')
                    ->date('d M Y')
                    ->sortable()
                    ->label('Tanggal')
                    ->badge(),
                Tables\Columns\TextColumn::make('note')
                    ->limit(50)
                    ->label('Catatan')
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('note')
                    ->label('Kategori')
                    ->options([
                        'Gaji' => 'Gaji',
                        'Gas' => 'Gas',
                        'Listrik' => 'Listrik',
                        'Air' => 'Air',
                        'Transport' => 'Transport',
                        'Bahan Baku' => 'Bahan Baku',
                        'Lainnya' => 'Lainnya',
                    ]),
                Tables\Filters\Filter::make('date')
                    ->form([
                        Forms\Components\DatePicker::make('date_from')
                            ->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('date_to')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['date_from'], fn($q) => $q->whereDate('date', '>=', $data['date_from']))
                            ->when($data['date_to'], fn($q) => $q->whereDate('date', '<=', $data['date_to']));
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
                Tables\Actions\EditAction::make()
                    ->icon('heroicon-m-pencil-square'),
                Tables\Actions\DeleteAction::make()
                    ->icon('heroicon-m-trash'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->label('Catat Pengeluaran Pertama')
                    ->icon('heroicon-o-plus'),
            ])
            ->emptyStateHeading('Belum ada pengeluaran')
            ->emptyStateDescription('Catat pengeluaran operasional Anda di sini')
            ->emptyStateIcon('heroicon-o-banknotes')
            ->defaultSort('date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExpenses::route('/'),
            'create' => Pages\CreateExpense::route('/create'),
            'edit' => Pages\EditExpense::route('/{record}/edit'),
        ];
    }
}
