<?php

namespace App\Filament\Resources\TableOrderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class TableOrderItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('menu_id')
                    ->relationship('menu', 'name')
                    ->disabled()
                    ->label('Menu'),
                Forms\Components\TextInput::make('qty')
                    ->disabled()
                    ->numeric()
                    ->label('Qty'),
                Forms\Components\TextInput::make('price')
                    ->disabled()
                    ->numeric()
                    ->prefix('Rp')
                    ->label('Harga'),
                Forms\Components\TextInput::make('cost_price')
                    ->disabled()
                    ->numeric()
                    ->prefix('Rp')
                    ->label('Harga Modal'),
                Forms\Components\TextInput::make('subtotal')
                    ->disabled()
                    ->numeric()
                    ->prefix('Rp')
                    ->label('Subtotal'),
                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => 'Menunggu',
                        'served' => 'Disajikan',
                    ])
                    ->disabled()
                    ->label('Status'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('menu.name')
            ->columns([
                Tables\Columns\TextColumn::make('menu.name')
                    ->label('Menu'),
                Tables\Columns\TextColumn::make('qty')
                    ->label('Qty'),
                Tables\Columns\TextColumn::make('price')
                    ->money('IDR')
                    ->label('Harga'),
                Tables\Columns\TextColumn::make('cost_price')
                    ->money('IDR')
                    ->label('Harga Modal'),
                Tables\Columns\TextColumn::make('subtotal')
                    ->money('IDR')
                    ->label('Subtotal'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'served' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Menunggu',
                        'served' => 'Disajikan',
                        default => $state,
                    })
                    ->label('Status'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->actions([
                //
            ])
            ->bulkActions([
                //
            ]);
    }
}
