<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Manajemen Menu';

    protected static ?int $navigationSort = 0;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Kategori')
                    ->description('Masukkan detail kategori menu')
                    ->icon('heroicon-o-rectangle-stack')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->label('Nama Kategori')
                            ->placeholder('Contoh: Bakso, Mie Ayam, Minuman')
                            ->helperText('Nama kategori untuk mengelompokkan menu')
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn(Forms\Set $set, $state) => $set('slug', Str::slug($state)))
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->label('Slug')
                            ->helperText('URL-friendly version dari nama (auto-generated)')
                            ->prefix(url('/categories') . '/')
                            ->columnSpanFull(),
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('icon')
                                    ->maxLength(50)
                                    ->label('Icon')
                                    ->placeholder('heroicon-o-fire')
                                    ->helperText('Heroicon name (contoh: heroicon-o-fire, heroicon-o-cube)')
                                    ->columnSpanFull(),
                                Forms\Components\Select::make('color')
                                    ->label('Warna Badge')
                                    ->options([
                                        'primary' => 'Biru (Primary)',
                                        'success' => 'Hijau (Success)',
                                        'warning' => 'Kuning (Warning)',
                                        'danger' => 'Merah (Danger)',
                                        'info' => 'Cyan (Info)',
                                        'secondary' => 'Abu-abu (Secondary)',
                                    ])
                                    ->default('primary')
                                    ->helperText('Warna badge di kasir'),
                                Forms\Components\TextInput::make('sort_order')
                                    ->numeric()
                                    ->label('Urutan')
                                    ->default(0)
                                    ->helperText('Urutan tampilan (makin kecil makin awal)'),
                            ]),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true)
                            ->helperText('Kategori aktif akan ditampilkan di kasir'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->label('Nama Kategori')
                    ->weight('bold')
                    ->icon(fn(Category $record): string => $record->icon ?? 'heroicon-o-rectangle-stack')
                    ->iconColor(fn(Category $record): string => $record->color ?? 'primary')
                    ->description(fn(Category $record): string => $record->menus_count . ' menu'),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable()
                    ->label('Slug')
                    ->color('gray')
                    ->badge(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Aktif')
                    ->trueColor('success')
                    ->falseColor('danger'),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable()
                    ->label('Urutan')
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status')
                    ->trueLabel('Hanya Aktif')
                    ->falseLabel('Hanya Nonaktif')
                    ->native(false),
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
                    ->label('Tambah Kategori Pertama')
                    ->icon('heroicon-o-plus'),
            ])
            ->emptyStateHeading('Belum ada kategori')
            ->emptyStateDescription('Buat kategori untuk mengelompokkan menu Anda')
            ->emptyStateIcon('heroicon-o-rectangle-stack');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
