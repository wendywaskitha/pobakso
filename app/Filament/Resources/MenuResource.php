<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MenuResource\Pages;
use App\Models\Menu;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\Storage;

class MenuResource extends Resource
{

    protected static ?string $navigationIcon = 'heroicon-o-fire';

    protected static ?string $navigationGroup = 'Manajemen Menu';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Menu')
                    ->description('Masukkan detail menu bakso')
                    ->icon('heroicon-o-fire')
                    ->schema([
                        Forms\Components\Select::make('category_id')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->label('Kategori')
                            ->placeholder('Pilih kategori menu')
                            ->helperText('Pilih kategori untuk menu ini')
                            ->columnSpanFull()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->label('Nama Kategori'),
                                Forms\Components\TextInput::make('slug')
                                    ->required(),
                                Forms\Components\Select::make('color')
                                    ->options([
                                        'primary' => 'Biru',
                                        'success' => 'Hijau',
                                        'warning' => 'Kuning',
                                        'danger' => 'Merah',
                                    ])
                                    ->default('primary'),
                            ]),
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->label('Nama Menu')
                            ->placeholder('Contoh: Bakso Urat, Bakso Keju, Mie Ayam')
                            ->helperText('Nama menu yang akan ditampilkan di kasir')
                            ->columnSpanFull(),
                        FileUpload::make('image')
                            ->label('Gambar Menu')
                            ->image()
                            ->imageEditor()
                            ->directory('menus')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->acceptedFileTypes(['image/*'])
                            ->imageCropAspectRatio('1:1')
                            ->imageResizeTargetWidth(400)
                            ->imageResizeTargetHeight(400)
                            ->helperText('Upload foto menu (opsional, max 2MB)')
                            ->columnSpanFull()
                            ->previewable(true)
                            ->openable(true),
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('price')
                                    ->required()
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->label('Harga Jual')
                                    ->helperText('Harga yang dibayar pelanggan')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Get $get, Set $set, $state) {
                                        $costPrice = $get('cost_price') ?? 0;
                                        if ($state && $costPrice) {
                                            $margin = $state - $costPrice;
                                            $set('_margin_display', $margin);
                                        }
                                    }),
                                Forms\Components\TextInput::make('cost_price')
                                    ->required()
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->label('Harga Modal')
                                    ->helperText('Harga pokok produksi')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Get $get, Set $set, $state) {
                                        $price = $get('price') ?? 0;
                                        if ($price && $state) {
                                            $margin = $price - $state;
                                            $set('_margin_display', $margin);
                                        }
                                    }),
                            ]),
                        Forms\Components\Placeholder::make('_margin_display')
                            ->label('Estimasi Keuntungan per Porsi')
                            ->content(function (Get $get) {
                                $price = $get('price') ?? 0;
                                $costPrice = $get('cost_price') ?? 0;
                                if ($price && $costPrice) {
                                    $margin = $price - $costPrice;
                                    return 'Rp ' . number_format($margin, 0, ',', '.');
                                }
                                return '-';
                            }),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Gambar')
                    ->circular()
                    ->size(50)
                    ->defaultImageUrl(url('storage/placeholder-menu.png'))
                    ->square(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->label('Nama Menu')
                    ->description(fn(Menu $record): string => 'Modal: Rp ' . number_format($record->cost_price, 0, ',', '.'))
                    ->weight('bold')
                    ->icon('heroicon-o-fire')
                    ->iconColor('warning'),
                Tables\Columns\TextColumn::make('category.name')
                    ->searchable()
                    ->label('Kategori')
                    ->badge()
                    ->color(fn(Menu $record): string => $record->category?->color ?? 'gray')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('price')
                    ->money('IDR')
                    ->sortable()
                    ->label('Harga Jual')
                    ->color('success')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('cost_price')
                    ->money('IDR')
                    ->sortable()
                    ->label('Harga Modal')
                    ->color('gray'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->relationship('category', 'name')
                    ->label('Kategori')
                    ->searchable()
                    ->preload(),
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
                    ->label('Tambah Menu Pertama')
                    ->icon('heroicon-o-plus'),
            ])
            ->emptyStateHeading('Belum ada menu')
            ->emptyStateDescription('Mulai tambahkan menu bakso Anda untuk memulai transaksi')
            ->emptyStateIcon('heroicon-o-fire');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMenus::route('/'),
            'create' => Pages\CreateMenu::route('/create'),
            'edit' => Pages\EditMenu::route('/{record}/edit'),
        ];
    }
}
