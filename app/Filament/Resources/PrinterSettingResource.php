<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PrinterSettingResource\Pages;
use App\Filament\Resources\PrinterSettingResource\RelationManagers;
use App\Models\PrinterSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PrinterSettingResource extends Resource
{
    protected static ?string $model = PrinterSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-printer';

    protected static ?string $navigationGroup = 'Sistem';

    protected static ?string $modelLabel = 'Pengaturan Printer';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Printer')
                    ->schema([
                        Forms\Components\TextInput::make('printer_name')
                            ->label('Nama Printer')
                            ->required()
                            ->default('Printer Kasir'),
                        Forms\Components\Select::make('connection_type')
                            ->label('Tipe Koneksi')
                            ->options([
                                'usb' => 'USB',
                                'network' => 'Network (LAN/IP)',
                                'bluetooth' => 'Bluetooth',
                            ])
                            ->required()
                            ->default('usb'),
                        Forms\Components\TextInput::make('printer_address')
                            ->label('Alamat/IP Printer')
                            ->placeholder('e.g. 192.168.1.100 or /dev/usb/lp0')
                            ->helperText('Kosongkan jika menggunakan USB kustom (tergantung driver)'),
                        Forms\Components\Select::make('paper_width')
                            ->label('Lebar Kertas')
                            ->options([
                                58 => '58mm',
                                80 => '80mm',
                            ])
                            ->required()
                            ->default(58),
                    ])->columns(2),

                Forms\Components\Section::make('Format Struk')
                    ->schema([
                        Forms\Components\Textarea::make('header_text')
                            ->label('Pesan Header')
                            ->placeholder('e.g. Selamat Datang di Bakso Yulia'),
                        Forms\Components\Textarea::make('footer_text')
                            ->label('Pesan Footer')
                            ->placeholder('e.g. Terima Kasih atas Kunjungan Anda'),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('printer_name')
                    ->label('Nama Printer')
                    ->searchable(),
                Tables\Columns\TextColumn::make('connection_type')
                    ->label('Koneksi')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'usb' => 'success',
                        'network' => 'info',
                        'bluetooth' => 'warning',
                    }),
                Tables\Columns\TextColumn::make('paper_width')
                    ->label('Lebar Kertas')
                    ->formatStateUsing(fn ($state) => $state . 'mm'),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('testPrint')
                    ->label('Cetak Test')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->url(fn (PrinterSetting $record): string => route('printer.test', $record))
                    ->openUrlInNewTab(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManagePrinterSettings::route('/'),
        ];
    }
}
